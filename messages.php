<?php
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Liste des messages</title>
</head>
<body>
    <h1>Messages reçus</h1>
<?php
    // On vérifie si le fichier existe
    if (file_exists('data.txt')) {
        // On lit tout le contenu du fichier dans une seule chaîne
        $content = file_get_contents('data.txt');

        // On affiche le contenu en convertissant les sauts de ligne (\n) en balises <br>
        echo nl2br($content);
    } else {
        echo "<p>Aucun message pour le moment.</p>";
    }
?>
</body>
</html>
