<?php
require_once('bdd_connect.php');

// Initialiser les variables
$newAccount = $newAccountName = $error = '';

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $newAccount = $_POST['numerocompte'];
    $newAccountName = $_POST['libelle_plan'];
    $existingAccount = $_POST['existing_account'];
    
    // Insérer le nouveau compte après le compte sélectionné
    $insertNewAccount = $bdd->prepare("INSERT INTO plancomptable (numerocompte, libelle_plan) VALUES (?, ?)");
    $insertNewAccount->execute([$newAccount, $newAccountName]);
    
    // Message de succès
    $error = "Le nouveau compte a été inséré avec succès.";
}

// Récupérer la liste des numéros et noms de compte existants
$response = $bdd->query('SELECT numerocompte, libelle_plan FROM plancomptable');
$accounts = $response->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/carousel.css">
    <title>Créer un nouveau compte</title>
    <script src="../js/jquery.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="../js/script.js"></script>
</head>

<body>
    <?php require_once('menu.php'); ?>
    <div id="nouveaucompte">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h1 style="font-size:25px;text-align:center;color:black;">Créer un nouveau compte</h1>
                    <form method="POST" action="creation_insertion.php">
                        <?php if ($error) echo "<p style='color: green;'>$error</p>"; ?>
                        <label for="existing_account">Sélectionner un compte existant :</label>
                        <select name="existing_account" id="existing_account" required>
                            <?php foreach ($accounts as $account): ?>
                                <option value="<?= $account['numerocompte'] ?>"><?= $account['numerocompte'] ?> - <?= $account['libelle_plan'] ?></option>
                            <?php endforeach; ?>
                        </select><br><br>
                        <label for="numerocompte">Nouveau numéro de compte :</label>
                        <input type="text" name="numerocompte" id="numerocompte" required><br><br>
                        <label for="libelle_plan">Nouveau nom de compte :</label>
                        <input type="text" name="libelle_plan" id="libelle_plan" required><br><br>
                        <input type="submit" value="Créer">
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
