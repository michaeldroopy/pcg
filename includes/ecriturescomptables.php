<?php
require_once ('bdd_connect.php');

// Vérifier si le formulaire a été soumis
if (!empty($_POST)) {
    // Traiter les données du formulaire
    $dateoperation = $_POST['date_operation'];
    $journal = $_POST['journal'];
    $compte = $_POST['numerocompte'];
    $libelle = $_POST['libelle_comptable'];
    $debit = $_POST['debit'];
    $credit = $_POST['credit'];

    // Vérifier si le compte existe déjà dans la table ecriturescomptables
    $checkQuery = $bdd->prepare("SELECT COUNT(*) AS count FROM ecriturescomptables WHERE numerocompte = ?");
    $checkQuery->execute([$compte]);
    $result = $checkQuery->fetch();
    $checkQuery->closeCursor();

    if ($result['count'] > 0) {
        // Mettre à jour les données du compte
        $updateQuery = $bdd->prepare("UPDATE ecriturescomptables SET date_operation = ?, journal = ?, libelle_comptable = ?, debit = ?, credit = ? WHERE numerocompte = ?");
        $updateQuery->execute([$dateoperation, $journal, $libelle, $debit, $credit, $compte]);
    } else {
        // Créer un nouveau compte
        $insertQuery = $bdd->prepare("INSERT INTO ecriturescomptables (date_operation, journal, numerocompte, libelle_comptable, debit, credit) VALUES (?, ?, ?, ?, ?, ?)");
        $insertQuery->execute([$dateoperation, $journal, $compte, $libelle, $debit, $credit]);
    }

    // Rediriger vers la page après traitement du formulaire
    header("Location: ecriturescomptables.php");
    exit(); // Arrêter l'exécution du script
}

// Récupérer les données de la table ecriturescomptables
$response = $bdd->query('SELECT * FROM ecriturescomptables');
$ecriturescomptables = $response->fetchAll();
$response->closeCursor();

// Calcul des totaux débiteurs et créditeurs et solde respectif
$response1 = $bdd->query('SELECT SUM(debit) AS soldedebiteur, SUM(credit) AS soldecrediteur FROM ecriturescomptables');
$totaux = $response1->fetchAll();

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
    <title>Comptabilité - Ecritures comptables</title>
    <script src="../js/jquery.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="../js/script.js"></script>
</head>

<body>

<?php
require_once('menu.php');
?>
    <div id="ecriturescomptables">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h1 style="font-size:25px;text-align:center;color:black;">Journal des écritures</h1>
                    <form name="ecriturescomptables" method="POST" action="ecriturescomptables.php">
                        <input name="date_operation" id="date_operation" type="date" placeholder="date">
                        <input name="journal" id="journal" type="text" placeholder="journal">
                        <input name="numerocompte" id="numerocompte" type="text" placeholder="numéro de compte">
                        <input name="debit" id="debit" type="text" placeholder="débit">
                        <input name="credit" id="credit" type="text" placeholder="crédit"><br>
                        <input type="submit" value="Envoyer">
                    </form><br>
                    <?php
                    if (!empty($ecriturescomptables)){
                        $response = $bdd->query('SELECT * FROM ecriturescomptables');
                        $ecriturescomptables = $response->fetchAll();
                        setlocale(LC_ALL, ['fr_FR.UTF8','fra', 'french']);
                    }
                    ?>
                    <div>
                        <table>
                            <thead>
                                <?php
                                    if (!empty($totaux)){
                                        foreach($totaux as $total){
                                            $totaldebit = $total['soldedebiteur'];
                                            $totalcredit = $total['soldecrediteur'];
                                            echo '<tr><td colspan = 4 class="bg">'.'</td><td class="totaux">'.number_format($totaldebit, 2, ',', ' ').'</td><td class="totaux">'.number_format($totalcredit, 2, ',', ' ').'</td></tr>';
                                        }
                                    }
                                ?>
                                <tr>
                                    <th>Date</th>
                                    <th>Journal</th>
                                    <th>N° de compte</th>
                                    <th>Libellé</th>
                                    <th>Débit</th>
                                    <th>Crédit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                   if (!empty($ecriturescomptables)) {
                                    $formatter = new NumberFormatter('fr_FR', NumberFormatter::DECIMAL);
                                    $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, 2); // Nombre de décimales

                                    foreach ($ecriturescomptables as $data) {
                                        $dateoperation = new DateTime($data['date_operation']);
                                        $debit = htmlspecialchars($data['debit']);
                                        $credit = htmlspecialchars($data['credit']);

                                        if ($debit == 0) {
                                            echo '<tr><td>'.$dateoperation->format('d F Y').'</td><td>'.htmlspecialchars($data['journal']).'</td><td>'.htmlspecialchars($data['numerocompte']).'</td><td>'.htmlspecialchars($data['libelle_comptable']).'</td><td>'.''.'</td><td>'.$formatter->format($credit).'</td></tr>';
                                        } else {
                                            echo '<tr><td>'.$dateoperation->format('d F Y').'</td><td>'.htmlspecialchars($data['journal']).'</td><td>'.htmlspecialchars($data['numerocompte']).'</td><td>'.htmlspecialchars($data['libelle_comptable']).'</td><td>'.$formatter->format($debit).'</td><td>'.''.'</td></tr>';
                                        }
                                    }
                                }
                                ?>
                            </tbody>
                            <tfoot>
                                
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
