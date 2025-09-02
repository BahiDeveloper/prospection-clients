<?php
// Initialiser la session
session_start();

// Vérifier si un message de succès existe
$success_message = $_SESSION['success'] ?? null;
$client_id = $_SESSION['client_id'] ?? null;

// Si aucun message de succès, rediriger vers la page d'accueil
if (!$success_message) {
    header("Location: index.php");
    exit;
}

// Récupérer les informations du client si l'ID est disponible
$client_info = null;
if ($client_id) {
    require_once("includes/config.php");

    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare("SELECT * FROM clients_visite WHERE id_client = :id_client");
        $stmt->bindParam(':id_client', $client_id);
        $stmt->execute();

        $client_info = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Ignorer l'erreur et continuer sans les infos du client
    }

    // Fermer la connexion
    $conn = null;
}

// Supprimer les messages et données de session
unset($_SESSION['success']);
unset($_SESSION['client_id']);

// Inclure le header
include_once("includes" . DIRECTORY_SEPARATOR . "header.php");
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="form-container">
            <!-- Logo en haut du formulaire -->
            <div class="logo-container">
                <img src="assets/images/logo/logo-1.png" alt="DYM MANUFACTURE Logo" class="logo">
            </div>

            <div class="alert alert-success success-alert mb-4">
                <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
            </div>

            <h2 class="mb-4 text-center">Merci pour votre enregistrement!</h2>

            <?php if ($client_info): ?>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">Résumé de vos informations</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Nom:</strong> <?php echo htmlspecialchars($client_info['nom']); ?></p>
                                <p><strong>Prénoms:</strong> <?php echo htmlspecialchars($client_info['prenoms']); ?></p>
                                <p><strong>Type de client:</strong>
                                    <?php echo ucfirst(htmlspecialchars($client_info['type_client'])); ?></p>
                                <p><strong>Téléphone:</strong> <?php echo htmlspecialchars($client_info['telephone']); ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Lieu d'habitation:</strong>
                                    <?php echo htmlspecialchars($client_info['lieu_habitation']); ?></p>
                                <p><strong>Email:</strong>
                                    <?php echo $client_info['email'] ? htmlspecialchars($client_info['email']) : 'Non renseigné'; ?>
                                </p>
                                <p><strong>Centres d'intérêt:</strong>
                                    <?php echo $client_info['centres_interet'] ? htmlspecialchars($client_info['centres_interet']) : 'Aucun'; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="text-center mt-4">
                <p>Un membre de notre équipe vous contactera prochainement.</p>
                <div class="mt-4">
                    <a href="index.php" class="btn btn-primary me-2">
                        <i class="fas fa-user-plus me-2"></i>Nouvel enregistrement
                    </a>
                    <a href="liste_clients.php" class="btn btn-outline-primary">
                        <i class="fas fa-list me-2"></i>Liste des clients
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Inclure le footer (si vous en avez un)
include_once("includes" . DIRECTORY_SEPARATOR . "footer.php");
?>