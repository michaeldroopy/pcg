<?php
require_once('bdd_connect.php');

// Traitement de l'insertion si le formulaire est soumis
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nouveauNumero']) && isset($_POST['nouveauNom'])) {
    // Récupération des données du formulaire
    $nouveauNumero = $_POST['nouveauNumero'];
    $nouveauNom = $_POST['nouveauNom'];
    
    // Préparation de la requête d'insertion
    $stmt = $bdd->prepare("INSERT INTO plancomptable (numerocompte, libelle_plan) VALUES (:numerocompte, :libelle_plan)");
    
    // Liaison des paramètres
    $stmt->bindParam(':numerocompte', $nouveauNumero);
    $stmt->bindParam(':libelle_plan', $nouveauNom);
    
    // Exécution de la requête
    $stmt->execute();
}

// Sélection du plan comptable avec tri par numéro de compte
$response = $bdd->query('SELECT * FROM plancomptable ORDER BY numerocompte ASC');
$plancomptable = $response->fetchAll();
$response->closeCursor();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Comptabilité - Plan comptable</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/carousel.css">
    <script src="../js/jquery.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/script.js"></script>
    
    <style>
        /* Définir la largeur de la colonne contenant le nom du compte */
        .libelle_plan {
            width: 1000px; /* Changer la valeur selon vos besoins */
        }
    </style>
</head>
<?php
require_once('menu.php');
?>
<body>
    <!-- Formulaire pour insérer un nouvel enregistrement -->
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <form id="insertForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <input type="text" name="nouveauNumero" placeholder="Nouveau numéro de compte">
                    <input type="text" name="nouveauNom" placeholder="Nouveau nom de compte">
                    <button type="submit">Insérer</button>
                </form>
            </div>
        </div>
    </div>

    <div id="plancomptable">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <table>
                        <thead>
                            <tr>
                                <th class="compte">N° de compte</th>
                                <th class="libelle_plan">Nom du compte</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Affichage des numéros de comptes
                            foreach ($plancomptable as $compte) {
                                echo "<tr>";
                                echo "<td>" . $compte['numerocompte'] . "</td>";
                                echo "<td>" . $compte['libelle_plan'] . "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
