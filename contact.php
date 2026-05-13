<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone    = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $price    = isset($_POST['price']) ? trim($_POST['price']) : '';
    $comments = isset($_POST['comments']) ? trim($_POST['comments']) : '';
    $host     = $_SERVER['HTTP_HOST'];
    if (empty($name) || empty($email) || empty($price)) {
        echo "<script>
            alert('Erreur : Merci de remplir tous les champs obligatoires (Nom, E-mail et Prix).');
            window.history.back();
        </script>";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>
            alert('Erreur : Veuillez entrer une adresse e-mail valide.');
            window.history.back();
        </script>";
        exit;
    }

    $to      = "hello@vincentgo.fr";
    $subject = "Nouvelle offre pour le domaine : $host";
    
    $message = "Une nouvelle offre a été déposée pour $host\n\n";
    $message .= "Détails de l'intéressé :\n";
    $message .= "----------------------------------\n";
    $message .= "Nom complet : $name\n";
    $message .= "E-mail      : $email\n";
    $message .= "Téléphone   : " . ($phone ? $phone : "Non renseigné") . "\n";
    $message .= "Prix offert : $price €\n\n";
    $message .= "Message additionnel :\n" . ($comments ? $comments : "Aucun message.");

    $headers = "From: no-reply@$host\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // Envoi de l'email et retour utilisateur
    if (mail($to, $subject, $message, $headers)) {
        echo "<script>
            alert('Félicitations ! Votre offre a été transmise avec succès.');
            window.location.href = 'index.php';
        </script>";
    } else {
        echo "<script>
            alert('Désolé, une erreur technique est survenue. Veuillez réessayer plus tard.');
            window.history.back();
        </script>";
    }
} else {
    header("Location: index.php");
    exit;
}