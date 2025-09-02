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

// Récupérer les messages d'erreur et les données du formulaire s'ils existent
$error_message = $_SESSION['error'] ?? null;
$form_data = $_SESSION['form_data'] ?? [];

// Supprimer les messages et données de la session
unset($_SESSION['error']);
unset($_SESSION['form_data']);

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

    // Si les données de formulaire n'existent pas (première visite), utiliser les données du client
    if (empty($form_data)) {
        $form_data = [
            'client_type' => $client['type_client'],
            'gender' => $client['sexe'],
            'last_name' => $client['nom'],
            'first_name' => $client['prenoms'],
            'profession' => $client['profession'],
            'phone' => $client['telephone'],
            'email' => $client['email'],
            'location' => $client['lieu_habitation'],
            'comments' => $client['commentaires'],
            'interests' => $client['centres_interet'] ? explode(', ', $client['centres_interet']) : []
        ];

        // Vérifier si "Autre" est dans les intérêts
        $default_interests = ['Technologie', 'Mécanique', 'Électronique', 'Automobile', 'Industrie'];
        $other_interests = array_diff($form_data['interests'], $default_interests);

        if (!empty($other_interests)) {
            $form_data['interests'][] = 'Autre';
            $form_data['other_interest'] = implode(', ', $other_interests);
            $form_data['interests'] = array_intersect($form_data['interests'], array_merge($default_interests, ['Autre']));
        }
    }

} catch (PDOException $e) {
    $_SESSION['error'] = "Erreur lors de la récupération des données: " . $e->getMessage();
    header("Location: liste_clients.php");
    exit;
}

// Fermer la connexion
$conn = null;

// Fonction pour récupérer les valeurs précédemment soumises
function getValue($key, $default = '')
{
    global $form_data;
    return isset($form_data[$key]) ? htmlspecialchars($form_data[$key]) : $default;
}

// Fonction pour vérifier si une valeur est sélectionnée
function isSelected($key, $value)
{
    global $form_data;
    return isset($form_data[$key]) && $form_data[$key] === $value ? 'selected' : '';
}

// Fonction pour vérifier si une case est cochée
function isChecked($key, $value)
{
    global $form_data;
    return isset($form_data[$key]) && (
        (is_array($form_data[$key]) && in_array($value, $form_data[$key])) ||
        $form_data[$key] === $value
    ) ? 'checked' : '';
}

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

            <h1>Modification du Client</h1>

            <?php if ($error_message): ?>
                <div class="alert alert-danger error-alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form id="clientUpdateForm" action="actions/update_client.php" method="POST">
                <input type="hidden" name="client_id" value="<?php echo $client_id; ?>">

                <!-- Informations personnelles -->
                <div class="custom-section">
                    <h4 class="section-title"><i class="fas fa-user me-2"></i>Informations Personnelles</h4>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="clientType" class="form-label required-field">Type de client</label>
                            <select class="form-select" id="clientType" name="client_type" required>
                                <option value="">Sélectionnez</option>
                                <option value="particulier" <?php echo isSelected('client_type', 'particulier'); ?>>
                                    Particulier</option>
                                <option value="professionnel" <?php echo isSelected('client_type', 'professionnel'); ?>>
                                    Professionnel</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="gender" class="form-label required-field">Sexe</label>
                            <select class="form-select" id="gender" name="gender" required>
                                <option value="">Sélectionnez</option>
                                <option value="M" <?php echo isSelected('gender', 'M'); ?>>Masculin</option>
                                <option value="F" <?php echo isSelected('gender', 'F'); ?>>Féminin</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="lastName" class="form-label required-field">Nom</label>
                            <input type="text" class="form-control" id="lastName" name="last_name"
                                value="<?php echo getValue('last_name'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="firstName" class="form-label required-field">Prénoms</label>
                            <input type="text" class="form-control" id="firstName" name="first_name"
                                value="<?php echo getValue('first_name'); ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="profession" class="form-label">Profession</label>
                        <input type="text" class="form-control" id="profession" name="profession"
                            value="<?php echo getValue('profession'); ?>">
                    </div>
                </div>

                <!-- Informations de contact -->
                <div class="custom-section">
                    <h4 class="section-title"><i class="fas fa-address-book me-2"></i>Coordonnées</h4>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="phone" class="form-label required-field">Numéro de téléphone</label>
                            <input type="tel" class="form-control" id="phone" name="phone"
                                placeholder="Ex: 07 XX XX XX XX" value="<?php echo getValue('phone'); ?>" required>
                            <div class="form-text">Format: 07 XX XX XX XX ou 01 XX XX XX XX</div>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Adresse mail</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="exemple@email.com" value="<?php echo getValue('email'); ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label required-field">Lieu d'habitation</label>
                        <input type="text" class="form-control" id="location" name="location"
                            placeholder="Quartier, Commune, Ville" value="<?php echo getValue('location'); ?>" required>
                    </div>
                </div>

                <!-- Intérêts -->
                <div class="custom-section">
                    <h4 class="section-title"><i class="fas fa-heart me-2"></i>Centres d'intérêt</h4>

                    <div class="mb-3">
                        <p class="form-label">Sélectionnez vos centres d'intérêt:</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="interest1" name="interests[]"
                                        value="Technologie" <?php echo isChecked('interests', 'Technologie'); ?>>
                                    <label class="form-check-label" for="interest1">Technologie</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="interest2" name="interests[]"
                                        value="Mécanique" <?php echo isChecked('interests', 'Mécanique'); ?>>
                                    <label class="form-check-label" for="interest2">Mécanique</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="interest3" name="interests[]"
                                        value="Électronique" <?php echo isChecked('interests', 'Électronique'); ?>>
                                    <label class="form-check-label" for="interest3">Électronique</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="interest4" name="interests[]"
                                        value="Automobile" <?php echo isChecked('interests', 'Automobile'); ?>>
                                    <label class="form-check-label" for="interest4">Automobile</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="interest5" name="interests[]"
                                        value="Industrie" <?php echo isChecked('interests', 'Industrie'); ?>>
                                    <label class="form-check-label" for="interest5">Industrie</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="interestOther"
                                        name="interests[]" value="Autre" <?php echo isChecked('interests', 'Autre'); ?>>
                                    <label class="form-check-label" for="interestOther">Autre</label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-2" id="otherInterestContainer"
                            style="display: <?php echo isChecked('interests', 'Autre') ? 'block' : 'none'; ?>;">
                            <input type="text" class="form-control" id="otherInterest" name="other_interest"
                                placeholder="Précisez votre centre d'intérêt"
                                value="<?php echo getValue('other_interest'); ?>">
                        </div>
                    </div>
                </div>

                <!-- Notes ou commentaires supplémentaires -->
                <div class="mb-4">
                    <label for="comments" class="form-label">Commentaires supplémentaires</label>
                    <textarea class="form-control" id="comments" name="comments" rows="3"
                        placeholder="Informations complémentaires que vous souhaitez partager"><?php echo getValue('comments'); ?></textarea>
                </div>

                <!-- Boutons d'action -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="voir_client.php?id=<?php echo $client_id; ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Annuler
                    </a>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-2"></i>Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS et Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

<!-- Script personnalisé -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Afficher le champ "autre intérêt" lorsque la case "Autre" est cochée
        const otherInterestCheckbox = document.getElementById('interestOther');
        const otherInterestContainer = document.getElementById('otherInterestContainer');

        otherInterestCheckbox.addEventListener('change', function () {
            otherInterestContainer.style.display = this.checked ? 'block' : 'none';
        });

        // Validation du formulaire
        const form = document.getElementById('clientUpdateForm');

        form.addEventListener('submit', function (event) {
            // Vérification du numéro de téléphone (format ivoirien)
            const phoneInput = document.getElementById('phone');
            const phoneRegex = /^(0[1-9])\s?([0-9]{2})\s?([0-9]{2})\s?([0-9]{2})\s?([0-9]{2})$/;

            if (!phoneRegex.test(phoneInput.value.trim())) {
                alert('Veuillez entrer un numéro de téléphone valide (format: 07 XX XX XX XX)');
                phoneInput.focus();
                event.preventDefault();
                return false;
            }

            // Validation de l'email si renseigné
            const emailInput = document.getElementById('email');
            if (emailInput.value.trim() !== '') {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailInput.value.trim())) {
                    alert('Veuillez entrer une adresse email valide');
                    emailInput.focus();
                    event.preventDefault();
                    return false;
                }
            }
        });
    });
</script>
<?php
// Inclure le footer (si vous en avez un)
include_once("includes" . DIRECTORY_SEPARATOR . "footer.php");
?>