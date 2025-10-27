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
    <div id="inscription">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <section>
                        <h3>Inscription</h3>
                        <form name="inscription" method="post" action="index.php">
                            <label>Votre nom : <input name="nom" id="nom" type="text"></label><br>
                            <label>Votre prénom : <input name="prenom" id="prenom" type="text"></label><br>
                            <label>Votre fonction : <input name="emploi" id="emploi" type="text"></label><br>
                            <label>Votre mot de passe : <input name="password" id="password" type="text"></label><br>
                            <label>Confirmer votre mot de passe : <input name="confirmpassword" id="confirmpassword" type="text"></label><br>
                            <label><input type="submit" value="Inscription"></label>
                        </form>
                    </section>
                </div>
                <div class="col-sm-6">
                    <section>
                        <h3>Connection</h3>
                        <form name="connexion" method="post" action="index.php">
                            <label>Votre nom : <input name="nom" id="nom" type="text"></label><br>
                            <label>Votre prénom : <input name="prenom" id="prenom" type="text"></label><br>
                            <label>Votre fonction : <input name="emploi" id="emploi" type="text"></label><br>
                            <label>Votre mot de passe : <input name="password" id="password" type="text"></label><br>
                            <label>Confirmer votre mot de passe : <input name="confirmpassword" id="confirmpassword" type="text"></label><br>
                            <label><input type="submit" value="Connexion"></label>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
