<?php
// Initialiser la session
session_start();

// Récupérer les messages d'erreur et les données du formulaire s'ils existent
$error_message = $_SESSION['error'] ?? null;
$form_data = $_SESSION['form_data'] ?? [];

// Supprimer les messages et données de la session
unset($_SESSION['error']);
unset($_SESSION['form_data']);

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
?>
<?php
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

                    <h1>Enregistrement Client</h1>

                    <?php if ($error_message): ?>
                        <div class="alert alert-danger error-alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>

                    <form id="clientRegistrationForm" action="actions/ajouter_client.php" method="POST">
                        <!-- Informations personnelles -->
                        <div class="custom-section">
                            <h4 class="section-title"><i class="fas fa-user me-2"></i>Informations Personnelles</h4>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="clientType" class="form-label required-field">Type de client</label>
                                    <select class="form-select" id="clientType" name="client_type" required>
                                        <option value="">Sélectionnez</option>
                                        <option value="particulier" <?php echo isSelected('client_type', 'particulier'); ?>>Particulier</option>
                                        <option value="professionnel" <?php echo isSelected('client_type', 'professionnel'); ?>>Professionnel</option>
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
                                        placeholder="Ex: 07 XX XX XX XX" value="<?php echo getValue('phone'); ?>"
                                        required>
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
                                    placeholder="Quartier, Commune, Ville" value="<?php echo getValue('location'); ?>"
                                    required>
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
                                            <input class="form-check-input" type="checkbox" id="interest1"
                                                name="interests[]" value="Technologie" <?php echo isChecked('interests', 'Technologie'); ?>>
                                            <label class="form-check-label" for="interest1">Technologie</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" id="interest2"
                                                name="interests[]" value="Mécanique" <?php echo isChecked('interests', 'Mécanique'); ?>>
                                            <label class="form-check-label" for="interest2">Mécanique</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" id="interest3"
                                                name="interests[]" value="Électronique" <?php echo isChecked('interests', 'Électronique'); ?>>
                                            <label class="form-check-label" for="interest3">Électronique</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" id="interest4"
                                                name="interests[]" value="Automobile" <?php echo isChecked('interests', 'Automobile'); ?>>
                                            <label class="form-check-label" for="interest4">Automobile</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" id="interest5"
                                                name="interests[]" value="Industrie" <?php echo isChecked('interests', 'Industrie'); ?>>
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

                        <!-- Consentement RGPD -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="gdprConsent" name="gdpr_consent"
                                    required>
                                <label class="form-check-label" for="gdprConsent">
                                    J'accepte que DYM MANUFACTURE collecte et traite mes données personnelles
                                    conformément à sa
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#privacyPolicyModal">politique de
                                        confidentialité</a>. *
                                </label>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="d-flex justify-content-between mt-4">
                            <button type="reset" class="btn btn-reset">
                                <i class="fas fa-undo me-2"></i>Réinitialiser
                            </button>
                            <button type="submit" class="btn btn-submit">
                                <i class="fas fa-save me-2"></i>Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Politique de confidentialité -->
    <div class="modal fade" id="privacyPolicyModal" tabindex="-1" aria-labelledby="privacyPolicyModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="privacyPolicyModalLabel">Politique de Confidentialité</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>Collecte et utilisation des données personnelles</h6>
                    <p>DYM MANUFACTURE recueille les informations que vous nous fournissez lors de votre visite via ce
                        formulaire. Ces informations peuvent inclure votre nom, prénom, adresse e-mail, numéro de
                        téléphone, etc.</p>

                    <h6>Finalités du traitement</h6>
                    <p>Nous utilisons ces informations pour:</p>
                    <ul>
                        <li>Vous identifier et communiquer avec vous</li>
                        <li>Améliorer nos services et mieux comprendre vos besoins</li>
                        <li>Vous informer sur nos offres et nouveautés qui pourraient vous intéresser</li>
                    </ul>

                    <h6>Protection de vos données</h6>
                    <p>DYM MANUFACTURE prend toutes les mesures nécessaires pour protéger vos données personnelles
                        contre tout accès non autorisé, modification, divulgation ou destruction.</p>

                    <h6>Vos droits</h6>
                    <p>Conformément à la réglementation en vigueur, vous disposez d'un droit d'accès, de rectification,
                        d'effacement et de portabilité de vos données personnelles, ainsi que d'un droit d'opposition et
                        de limitation du traitement.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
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
            const form = document.getElementById('clientRegistrationForm');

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

                // Vérification de la case RGPD
                const gdprConsent = document.getElementById('gdprConsent');
                if (!gdprConsent.checked) {
                    alert('Vous devez accepter la politique de confidentialité pour continuer');
                    gdprConsent.focus();
                    event.preventDefault();
                    return false;
                }
            });
        });
    </script>
<?php
// Inclure le footer (si vous en avez un)
include_once("includes" . DIRECTORY_SEPARATOR . "footer.php");
?>