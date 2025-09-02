<?php
// Initialiser la session
session_start();

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifier si l'ID du client est présent
    if (!isset($_POST['client_id']) || empty($_POST['client_id'])) {
        $_SESSION['error'] = "Identifiant de client non spécifié.";
        header("Location: ../liste_clients.php");
        exit;
    }

    $client_id = (int) $_POST['client_id'];

    // Connexion à la base de données
    require_once("../includes/config.php");

    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Récupérer les données du formulaire
        $client_type = filter_input(INPUT_POST, 'client_type', FILTER_SANITIZE_STRING);
        $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_STRING);
        $last_name = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING);
        $first_name = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING);
        $profession = filter_input(INPUT_POST, 'profession', FILTER_SANITIZE_STRING);
        $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $location = filter_input(INPUT_POST, 'location', FILTER_SANITIZE_STRING);
        $comments = filter_input(INPUT_POST, 'comments', FILTER_SANITIZE_STRING);

        // Gérer les centres d'intérêt
        $interests = isset($_POST['interests']) ? $_POST['interests'] : [];
        $other_interest = filter_input(INPUT_POST, 'other_interest', FILTER_SANITIZE_STRING);

        // Ajouter l'autre intérêt si spécifié
        if (in_array('Autre', $interests) && !empty($other_interest)) {
            $interests = array_diff($interests, ['Autre']);
            $interests[] = $other_interest;
        }

        // Convertir le tableau des centres d'intérêt en chaîne
        $interests_str = implode(', ', $interests);

        // Nettoyer et formater le numéro de téléphone
        $phone = preg_replace('/\s+/', '', $phone);
        $phone = chunk_split($phone, 2, ' ');
        $phone = trim($phone);

        // Vérifier si le téléphone existe déjà pour un autre client
        $stmt = $conn->prepare("SELECT id_client FROM clients_visite WHERE telephone = :telephone AND id_client != :client_id");
        $stmt->bindParam(':telephone', $phone);
        $stmt->bindParam(':client_id', $client_id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            // Le numéro de téléphone existe déjà pour un autre client
            $_SESSION['error'] = "Un autre client utilise déjà ce numéro de téléphone.";
            $_SESSION['form_data'] = $_POST;
            header("Location: ../modifier_client.php?id=$client_id");
            exit;
        }

        // Vérifier si l'email existe déjà pour un autre client (si fourni)
        if (!empty($email)) {
            $stmt = $conn->prepare("SELECT id_client FROM clients_visite WHERE email = :email AND id_client != :client_id");
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':client_id', $client_id);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                // L'email existe déjà pour un autre client
                $_SESSION['error'] = "Un autre client utilise déjà cette adresse email.";
                $_SESSION['form_data'] = $_POST;
                header("Location: ../modifier_client.php?id=$client_id");
                exit;
            }
        }

        // Mettre à jour le client
        $sql = "UPDATE clients_visite 
                SET type_client = :type_client, 
                    sexe = :sexe, 
                    nom = :nom, 
                    prenoms = :prenoms, 
                    telephone = :telephone, 
                    email = :email, 
                    profession = :profession, 
                    lieu_habitation = :lieu_habitation, 
                    centres_interet = :centres_interet, 
                    commentaires = :commentaires
                WHERE id_client = :id_client";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':type_client', $client_type);
        $stmt->bindParam(':sexe', $gender);
        $stmt->bindParam(':nom', $last_name);
        $stmt->bindParam(':prenoms', $first_name);
        $stmt->bindParam(':telephone', $phone);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':profession', $profession);
        $stmt->bindParam(':lieu_habitation', $location);
        $stmt->bindParam(':centres_interet', $interests_str);
        $stmt->bindParam(':commentaires', $comments);
        $stmt->bindParam(':id_client', $client_id);

        $stmt->execute();

        // Rediriger vers la page des détails du client avec un message de succès
        $_SESSION['success'] = "Les informations du client ont été mises à jour avec succès!";
        header("Location: ../voir_client.php?id=$client_id");
        exit;

    } catch (PDOException $e) {
        // Gérer les erreurs de base de données
        $_SESSION['error'] = "Erreur lors de la mise à jour: " . $e->getMessage();
        $_SESSION['form_data'] = $_POST;
        header("Location: ../modifier_client.php?id=$client_id");
        exit;
    }

    // Fermer la connexion
    $conn = null;
} else {
    // Si accès direct au script sans soumission de formulaire
    header("Location: ../liste_clients.php");
    exit;
}
?>