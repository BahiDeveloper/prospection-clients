<?php
// Initialiser la session
session_start();

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

        // Vérifier si le téléphone existe déjà
        $stmt = $conn->prepare("SELECT id_client FROM clients_visite WHERE telephone = :telephone");
        $stmt->bindParam(':telephone', $phone);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            // Le numéro de téléphone existe déjà
            $_SESSION['error'] = "Un client avec ce numéro de téléphone existe déjà.";
            $_SESSION['form_data'] = $_POST;
            header("Location: index.php");
            exit;
        }

        // Vérifier si l'email existe déjà (si fourni)
        if (!empty($email)) {
            $stmt = $conn->prepare("SELECT id_client FROM clients_visite WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                // L'email existe déjà
                $_SESSION['error'] = "Un client avec cette adresse email existe déjà.";
                $_SESSION['form_data'] = $_POST;
                header("Location: index.php");
                exit;
            }
        }

        // Insérer le nouveau client
        $sql = "INSERT INTO clients_visite (type_client, sexe, nom, prenoms, telephone, email, profession, 
                lieu_habitation, centres_interet, commentaires)
                VALUES (:type_client, :sexe, :nom, :prenoms, :telephone, :email, :profession, 
                :lieu_habitation, :centres_interet, :commentaires)";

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

        $stmt->execute();

        // Récupérer l'ID du client nouvellement créé
        $client_id = $conn->lastInsertId();

        // Rediriger vers une page de confirmation
        $_SESSION['success'] = "Client enregistré avec succès!";
        $_SESSION['client_id'] = $client_id;
        header("Location: ../confirmation.php");
        exit;

    } catch (PDOException $e) {
        // Gérer les erreurs de base de données
        $_SESSION['error'] = "Erreur lors de l'enregistrement: " . $e->getMessage();
        $_SESSION['form_data'] = $_POST;
        header("Location: index.php");
        exit;
    }

    // Fermer la connexion
    $conn = null;
} else {
    // Si accès direct au script sans soumission de formulaire
    header("Location: ../index.php");
    exit;
}
?>