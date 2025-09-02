<?php
// Initialiser la session
session_start();

// Vérifier si l'ID est fourni
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Identifiant de client non spécifié.";
    header("Location: liste_clients.php");
    exit;
}

$client_id = (int) $_GET['id'];

// Récupérer les informations du client
require_once("includes/config.php");

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("SELECT * FROM clients_visite WHERE id_client = :id_client");
    $stmt->bindParam(':id_client', $client_id);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        $_SESSION['error'] = "Client non trouvé.";
        header("Location: liste_clients.php");
        exit;
    }

    $client = $stmt->fetch(PDO::FETCH_ASSOC);

    // Mettre à jour la date de dernière visite
    $update_stmt = $conn->prepare("UPDATE clients_visite SET derniere_visite = CURRENT_TIMESTAMP WHERE id_client = :id_client");
    $update_stmt->bindParam(':id_client', $client_id);
    $update_stmt->execute();

} catch (PDOException $e) {
    $_SESSION['error'] = "Erreur lors de la récupération des données: " . $e->getMessage();
    header("Location: liste_clients.php");
    exit;
}

// Fermer la connexion
$conn = null;

// Inclure le header
include_once("includes" . DIRECTORY_SEPARATOR . "header.php");
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Détails du Client</h2>
                <div>
                    <a href="liste_clients.php" class="btn btn-light btn-sm m-2">
                        <i class="fas fa-arrow-left me-1"></i> Retour
                    </a>
                    <a href="modifier_client.php?id=<?php echo $client_id; ?>" class="btn btn-warning btn-sm m-2">
                        <i class="fas fa-edit me-1"></i> Modifier
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="custom-section">
                            <h4 class="section-title"><i class="fas fa-user me-2"></i>Informations Personnelles</h4>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="140">ID Client:</th>
                                    <td><?php echo $client['id_client']; ?></td>
                                </tr>
                                <tr>
                                    <th>Type de client:</th>
                                    <td>
                                        <span
                                            class="badge bg-<?php echo $client['type_client'] === 'particulier' ? 'success' : 'info'; ?>">
                                            <?php echo ucfirst($client['type_client']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Sexe:</th>
                                    <td>
                                        <span
                                            class="badge bg-<?php echo $client['sexe'] === 'M' ? 'primary' : 'danger'; ?>">
                                            <?php echo $client['sexe'] === 'M' ? 'Masculin' : 'Féminin'; ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Nom complet:</th>
                                    <td><?php echo htmlspecialchars($client['nom']) . ' ' . htmlspecialchars($client['prenoms']); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Profession:</th>
                                    <td><?php echo $client['profession'] ? htmlspecialchars($client['profession']) : '<em class="text-muted">Non renseigné</em>'; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="custom-section">
                            <h4 class="section-title"><i class="fas fa-address-book me-2"></i>Coordonnées</h4>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="140">Téléphone:</th>
                                    <td><?php echo htmlspecialchars($client['telephone']); ?></td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td><?php echo $client['email'] ? htmlspecialchars($client['email']) : '<em class="text-muted">Non renseigné</em>'; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Lieu d'habitation:</th>
                                    <td><?php echo htmlspecialchars($client['lieu_habitation']); ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="custom-section">
                            <h4 class="section-title"><i class="fas fa-heart me-2"></i>Centres d'intérêt</h4>
                            <?php if ($client['centres_interet']): ?>
                                <?php
                                $interests = explode(', ', $client['centres_interet']);
                                ?>
                                <ul class="list-group">
                                    <?php foreach ($interests as $interest): ?>
                                        <li class="list-group-item">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <?php echo htmlspecialchars($interest); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p class="text-muted">Aucun centre d'intérêt renseigné.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="custom-section">
                            <h4 class="section-title"><i class="fas fa-calendar-alt me-2"></i>Informations Temporelles
                            </h4>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="180">Date d'enregistrement:</th>
                                    <td><?php echo date('d/m/Y à H:i', strtotime($client['date_enregistrement'])); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Dernière visite:</th>
                                    <td><?php echo date('d/m/Y à H:i', strtotime($client['derniere_visite'])); ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <?php if ($client['commentaires']): ?>
                    <div class="custom-section mt-3">
                        <h4 class="section-title"><i class="fas fa-comment me-2"></i>Commentaires</h4>
                        <div class="card">
                            <div class="card-body">
                                <?php echo nl2br(htmlspecialchars($client['commentaires'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="mt-4 text-center">
                    <a href="liste_clients.php" class="btn btn-secondary m-2">
                        <i class="fas fa-list me-1"></i> Retour à la liste
                    </a>
                    <a href="modifier_client.php?id=<?php echo $client_id; ?>" class="btn btn-warning m-2">
                        <i class="fas fa-edit me-1"></i> Modifier ce client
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