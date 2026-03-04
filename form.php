<?php

session_start();

if($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $message = isset($_POST['message']) ? $_POST['message'] : '';
    $error = [];

    // Si le nom est manquant , message d'erreur
    if (empty($name)){
        $error[] ="Le nom est manquant";
    }

    // Si l'email est manquant , message d'erreur
    if (empty($email)){
        $error[] = "l'email est manquant";
    }

    // Si le message est manquant , message d'erreur
    if (empty($message)){
        $error[] = "Le message est manquant";
    }

    if (empty($error)) {
        $data= "name: $name | email: $email | message: $message \n\n ";
        // Stockage des données
        file_put_contents('data.txt', $data ,FILE_APPEND);
        $_SESSION["success_message"] = "Message envoyé avec succès !";
    }
    

}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Formulaire de contact avec sessions et fichiers</title>
</head>
<body>
<?php
if (isset($_SESSION['success_message'])) {
    echo $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
?>
<form action="form.php" method="post">
    <label for="name">Nom:
        <input type="text" id="name" name="name" required><br>
    </label>
    <label for="email">Email:
        <input type="email" id="email" name="email" required><br>
    </label>
    <label for="message">Message:
        <textarea id="message" name="message" required></textarea><br>
    </label>
    <button type="submit">Envoyer</button>
    <a href="messages.php">Voir les messages</a>
</form>
</body>
</html>
