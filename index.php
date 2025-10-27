<?php
require_once ('includes/bdd_connect.php');

$errors = array(); // Stockage des erreurs de validation

if (!empty($_POST)) {
    // Validation des champs
    $nom = trim($_POST['nom']);
    if (empty($nom)) {
        $errors[] = 'Le champ Nom est requis.';
    } elseif (!preg_match('/^[a-zA-Z\-\'ÀÁÂÃÄÅàáâãäåÒÓÔÕÖØòóôõöøÈÉÊËèéêëÇçÌÍÎÏìíîïÙÚÛÜùúûüÿÑñ ]{1,50}$/', $nom)) {
        $errors[] = 'Format invalide pour le champ Nom.';
    }

    $prenom = trim($_POST['prenom']);
    if (empty($prenom)) {
        $errors[] = 'Le champ Prénom est requis.';
    } elseif (!preg_match('/^[a-zA-Z\-\'ÀÁÂÃÄÅàáâãäåÒÓÔÕÖØòóôõöøÈÉÊËèéêëÇçÌÍÎÏìíîïÙÚÛÜùúûüÿÑñ ]{1,50}$/', $prenom)) {
        $errors[] = 'Format invalide pour le champ Prénom.';
    }

    $password = trim($_POST['password']);
    $confirmpassword = trim($_POST['confirmpassword']);
    if (empty($password)) {
        $errors[] = 'Le champ Mot de passe est requis.';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    } elseif ($password !== $confirmpassword) {
        $errors[] = 'Les mots de passe ne correspondent pas.';
    }

    // Si aucune erreur de validation, procéder à l'inscription
    if (empty($errors)) {
        // Hacher le mot de passe
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insérer les données dans la base de données (exemple)
        $stmt = $bdd->prepare("INSERT INTO users (nom, prenom, password) VALUES (?, ?, ?)");
        $stmt->execute([$nom, $prenom, $hashedPassword]);

        // Redirection vers une page de succès
        header("Location: includes/accueil.php");
        exit;
    }
}
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/carousel.css">
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script type="application/javascript" src="js/jquery-3.3.1.min.js"></script>
    <script src="js/script.js"></script>
    <title>Comptabilité</title>
</head>

<body>
    <div id="inscription" class="container">
        <div class="row">
            <div class="col-sm-6">
                <section>
                    <h3>Inscription</h3>
                    <form name="inscription" method="post" action="index.php">
                        <label>Votre nom : <input name="nom" id="nom" type="text"></label><br>
                        <label>Votre prénom : <input name="prenom" id="prenom" type="text"></label><br>
                        <label>Votre mot de passe : <input name="password" id="password" type="password"></label><br>
                        <label>Confirmer votre mot de passe : <input name="confirmpassword" id="confirmpassword" type="password"></label><br>
                        <label><input type="submit" value="Inscription"></label>
                    </form>
                </section>
            </div>
             <div class="col-sm-6">
                <section>
                    <h3>Connexion</h3>
                    <form name="connexion" method="post" action="index.php">
                        <label>Votre nom : <input name="nom" id="nom" type="text"></label><br>
                        <label>Votre prénom : <input name="prenom" id="prenom" type="text"></label><br>
                        <label>Votre mot de passe : <input name="password" id="password" type="password"></label><br>
                        <label>Confirmer votre mot de passe : <input name="confirmpassword" id="confirmpassword" type="password"></label><br>
                        <label><input type="submit" value="Connexion"></label>
                    </form>
                </section>
            </div>
        </div>
    </div>
</body>

</html>
