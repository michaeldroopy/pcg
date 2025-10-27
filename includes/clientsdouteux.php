<?php

require_once ('bdd_connect.php');

$response = $bdd->query('SELECT * FROM clientsdouteux');
$clientsdouteux = $response->fetchAll();
$response->closeCursor();
if(!empty($_POST)){ 
    if(empty($errors)){
            $date = $_POST['date'];
            $nom = $_POST['nom'];
            $irrecouvrable = $_POST['irrecouvrable'];
            $creancesTTC = $_POST['creancesTTC'];
            $creancesirrecouvrablesht = $_POST['creancesirrecouvrablesht'];
            $creancesirrecouvrablestva = $_POST['creancesirrecouvrablestva'];
            $creancesdouteusesttc = $_POST['creancesdouteusesttc'];
            $creancesdouteusesht = $_POST['creancesdouteusesht'];
            $provisionsTaux = $_POST['provisionsTaux'];
            $provisionsmontant = $_POST['provisionsmontant'];
            $provisionsanterieures = $_POST['provisionsanterieures'];
            $dotations = $_POST['dotations'];
            $reprises = $_POST['reprises'];
    }
}
if (!empty($_POST)) {
    // On traite le formulaire
    $errors = [];
    // On valide les données champs par champ
    if (!empty($_POST['date'])) {
        if (!preg_match('#^\d{4}-\d{2}-\d{2}$#', $_POST['date'])) {
            $errors[] = 'Champ date invalide';
        } else {
            $date = $_POST['date'];
        }
    } else {
        $errors[] = 'Champ date non renseigné';
}
    $nom = '';
    if (!empty($_POST['nom'])){
        if(!preg_match('#^[a-zA-Z\-\'ÀÁÂÃÄÅàáâãäåÒÓÔÕÖØòóôõöøÈÉÊËèéêëÇçÌÍÎÏìíîïÙÚÛÜùúûüÿÑñ ]{1,50}$#', $_POST['nom'])) {
            $errors[] = 'Champ Nom invalide';
        } else {
            $nom = $_POST['nom'];
        }
    } else {
        $errors[] = 'Champ Nom non renseigné';
    }
    $irrecouvrable = '';
    if (!empty($_POST['irrecouvrable'])){
        if(!in_array($_POST['irrecouvrable'], ['oui', 'non', 'OUI', 'NON'])) {
            $errors[] = 'Champ irrecouvrable invalide';
        } else {
            $irrecouvrable = $_POST['irrecouvrable'];
        }
    } else {
        $errors[] = 'Champ irrecouvrable non renseigné';
    }
    // on n'utilise pas !empty pour gérer le cas où la valeur est 0
    $creancesTTC = '';
    if (isset($_POST['creancesTTC'])){
        if(!preg_match('#^[0-9]{1,10}([.,][0-9]{1,2})?$#', $_POST['creancesTTC'])) {
            $errors[] = 'Champ creancesTTC invalide';
        } else {
            $creancesTTC = str_replace(',', '.', $_POST['creancesTTC']);
        }
    } else {
        $errors[] = 'Champ creancesTTC non renseigné';
    }
    $creancesirrecouvrablesht = '';
    if (isset($_POST['creancesirrecouvrablesht'])){
        if(!preg_match('#^[0-9]{1,10}([.,][0-9]{1,2})?$#', $_POST['creancesirrecouvrablesht'])) {
            $errors[] = 'Champ creancesirrecouvrablesht invalide';
        } else {
            $creancesirrecouvrablesht = str_replace(',', '.', $_POST['creancesirrecouvrablesht']);
        }
    } else {
        $errors[] = 'Champ creancesirrecouvrablesht non renseigné';
    }
    $creancesirrecouvrablestva = '';
    if (isset($_POST['creancesirrecouvrablestva'])){
        if(!preg_match('#^[0-9]{1,10}([.,][0-9]{1,2})?$#', $_POST['creancesirrecouvrablestva'])) {
            $errors[] = 'Champ creancesirrecouvrablestva invalide';
        } else {
            $creancesirrecouvrablestva = str_replace(',', '.', $_POST['creancesirrecouvrablestva']);
        }
    } else {
        $errors[] = 'Champ creancesirrecouvrablestva non renseigné';
    }
    $tauxtva = '';
    if (isset($_POST['tauxtva'])){
        if(!preg_match('#^[0-9]{1,10}([.,][0-9]{1,2})?$#', $_POST['tauxtva'])) {
            $errors[] = 'Champ taux TVA invalide';
        } else {
            $tauxtva = str_replace(',', '.', $_POST['tauxtva']);
        }
    } else {
        $errors[] = 'Champ taux TVA non renseigné';
    }
    $creancesdouteusesttc = '';
    if (isset($_POST['creancesdouteusesttc'])){
        if(!preg_match('#^[0-9]{1,10}([.,][0-9]{1,2})?$#', $_POST['creancesdouteusesttc'])) {
            $errors[] = 'Champ creancesdouteusesttc invalide';
        } else {
            $creancesdouteusesttc = str_replace(',', '.', $_POST['creancesdouteusesttc']);
        }
    } else {
        $errors[] = 'Champ creancesdouteusesttc non renseigné';
    }
    $creancesdouteusesht = '';
    if (isset($_POST['creancesdouteusesht'])){
        if(!preg_match('#^[0-9]{1,10}([.,][0-9]{1,2})?$#', $_POST['creancesdouteusesht'])) {
            $errors[] = 'Champ creancesdouteusesht invalide';
        } else {
            $creancesdouteusesht = str_replace(',', '.', $_POST['creancesdouteusesht']);
        }
    } else {
        $errors[] = 'Champ creancesdouteusesht non renseigné';
    }
    $provisionsTaux = '';
    if (isset($_POST['provisionsTaux'])){
        if(!preg_match('#^[0-9]{1,10}([.,][0-9]{1,2})?$#', $_POST['provisionsTaux'])) {
            $errors[] = 'Champ provisionsTaux invalide';
        } else {
            $provisionsTaux = str_replace(',', '.', $_POST['provisionsTaux']);
        }
    } else {
        $errors[] = 'Champ provisionsTaux non renseigné';
    }
    $provisionsmontant = '';
    if (isset($_POST['provisionsmontant'])){
        if(!preg_match('#^[0-9]{1,10}([.,][0-9]{1,2})?$#', $_POST['provisionsmontant'])) {
            $errors[] = 'Champ provisionsmontant invalide';
        } else {
            $provisionsmontant = str_replace(',', '.', $_POST['provisionsmontant']);
        }
    } else {
        $errors[] = 'Champ provisionsmontant non renseigné';
    }
    $provisionsanterieures = '';
    if (isset($_POST['provisionsanterieures'])){
        if(!preg_match('#^[0-9]{1,10}([.,][0-9]{1,2})?$#', $_POST['provisionsanterieures'])) {
            $errors[] = 'Champ provisionsanterieures invalide';
        } else {
            $provisionsanterieures = str_replace(',', '.', $_POST['provisionsanterieures']);
        }
    } else {
        $errors[] = 'Champ provisionsanterieures non renseigné';
    }
    $dotations = '';
    if (isset($_POST['dotations'])){
        if(!preg_match('#^[0-9]{1,10}([.,][0-9]{1,2})?$#', $_POST['dotations'])) {
            $errors[] = 'Champ dotations invalide';
        } else {
            $dotations = str_replace(',', '.', $_POST['dotations']);
        }
    } else {
        $errors[] = 'Champ dotations non renseigné';
    }
    $reprises = '';
    if (isset($_POST['reprises'])){
        if(!preg_match('#^[0-9]{1,10}([.,][0-9]{1,2})?$#', $_POST['reprises'])) {
            $errors[] = 'Champ reprises invalide';
        } else {
            $reprises = str_replace(',', '.', $_POST['reprises']);
        }
    } else {
        $errors[] = 'Champ reprises non renseigné';
    }
    // On insère si il n'y a pas d'erreurs : 
    if(empty($errors)){
        // insertion dans la BDD
        $clientsdouteux = $bdd->prepare("INSERT INTO clientsdouteux(date, nom, irrecouvrable, creancesTTC, creancesirrecouvrablesht, creancesirrecouvrablestva, creancesdouteusesttc, creancesdouteusesht, provisionsTaux, provisionsmontant, provisionsanterieures, dotations, reprises) VALUES(:date, :nom, :irrecouvrable, :creancesTTC, :creancesirrecouvrablesht, :creancesirrecouvrablestva, :creancesdouteusesttc, :creancesdouteusesht, :provisionsTaux, :provisionsmontant, :provisionsanterieures, :dotations, :reprises)");
        $clientsdouteux->execute(array('date'=> $date,
                                        ':nom' => $nom,
                                       ':irrecouvrable' => $irrecouvrable,
                                       ':creancesTTC' => $creancesTTC,
                                       ':creancesirrecouvrablesht' => $creancesirrecouvrablesht,
                                       ':creancesirrecouvrablestva' => $creancesirrecouvrablestva,
                                       ':creancesdouteusesttc' => $creancesdouteusesttc,
                                       ':creancesdouteusesht' => $creancesdouteusesht,
                                       ':provisionsTaux' => $provisionsTaux,
                                       ':provisionsmontant' => $provisionsmontant,
                                       ':provisionsanterieures' => $provisionsanterieures,
                                       ':dotations' => $dotations,
                                       ':reprises' => $reprises));
        $clientsdouteux->closeCursor();
    }
}
// Récupération des données de la table clientsdouteux
$response = $bdd->query('SELECT * FROM clientsdouteux');
$clientsdouteux = $response->fetchAll();
$response->closeCursor();

if(!empty($_POST)){
    echo '<script>window.location.href = "clientsdouteux.php";</script>';
}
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
    <title>Comptabilité - Clients douteux</title>
    <script src="../js/jquery.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script type="text/javascript" src="../js/calcul-fonctions.js"></script>
    <script type="application/javascript" src="../js/jquery-3.4.1.min.js"></script>
    <script src="../js/script.js"></script>
</head>

<body>
<?php
require_once('menu.php');

if (!empty($errors)) :
    foreach ($errors as $error) :
?>
    <div class="alert alert-danger" role="alert"><?php echo $error;?></div>
    <?php
    endforeach;
endif;
?>

    <?php 
if (!empty($successMsg)) :
?>
    <div class="alert alert-success" role="alert"><?php echo $successMsg;?></div>
    <?php
endif;
?>
    <div id="clientsdouteux">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h1 style="font-size:25px;text-align:center;color:black;">Tableau d'ajustement des provisions des clients douteux</h1>
                    <p>Remplir uniquement le <strong>nom du client</strong>, le montant de la <strong>créance TTC</strong>, le <strong>taux Provisions</strong> et <strong>Provisions antérieures</strong> ainsi que le <strong>taux de TVA</strong>. Ces 4 derniers sont au format 0.00. Cliquer sur <strong>Calculer</strong> et ensuite sur <strong>Envoyer</strong>.</p>
                    <form method="POST" action="clientsdouteux.php">
                        <label>Date :<input name="date_operation" id="date_operation" type="date" placeholder="date"></label>
                        <label>Nom du client :<input name="nom" id="nom" type="text"></label>
                        <label>Créances irrécouvrables :<input name="irrecouvrable" id="irrecouvrable" type="text"></label>
                        <label>Créances TTC :<input name="creancesTTC" id="creancesTTC" type="text"></label>
                        <label>Taux Provisions :<input name="provisionsTaux" id="provisionsTaux" type="text"></label>
                        <label>Provisions antérieures :<input name="provisionsanterieures" id="provisionsanterieures" type="text"></label>
                        <label>Taux TVA :<input name="tauxtva" id="tauxtva" type="text"></label>
                        <label>Montant Provisions :<input name="provisionsmontant" id="provisionsmontant" type="text"></label>
                        <label>Créances irrécouvrables HT :<input name="creancesirrecouvrablesht" id="creancesirrecouvrablesht" type="text"></label>
                        <label>Créances irrécouvrables TVA :<input name="creancesirrecouvrablestva" id="creancesirrecouvrablestva" type="text"></label>
                        <label>Créances douteuses TTC :<input name="creancesdouteusesttc" id="creancesdouteusesttc" type="text"></label>
                        <label>Créances douteuses HT :<input name="creancesdouteusesht" id="creancesdouteusesht" type="text"></label>
                        <label>Dotations :<input name="dotations" id="dotations" type="text"></label>
                        <label>Reprises :<input name="reprises" id="reprises" type="text"></label>
                        <label><input type="button" value="Calculer" onclick="Calculerclientsdouteux();"></label>
                        <label><input type="submit" value="Envoyer"></label>
                    </form><br>
                    <table class="test">
                        <thead>
                            <tr>
                                <th rowspan="2">Date</th>
                                <th rowspan="2">Clients</th>
                                <th rowspan="2">Créances TTC</th>
                                <th rowspan="2">Créances TTC</th>
                                <th colspan="2">Créances irrécouvrables</th>
                                <th colspan="2">Créances douteuses</th>
                                <th colspan="2">Provisions</th>
                                <th rowspan="2">Provisions antérieures</th>
                                <th colspan="2">Ajustements</th>
                            </tr>
                            <tr>
                                <th>Hors Taxes</th>
                                <th>TVA</th>
                                <th>TTC</th>
                                <th>Hors Taxes</th>
                                <th>Taux</th>
                                <th>Montant</th>
                                <th>Dotation</th>
                                <th>Reprises</th>
                            </tr>
                        </thead>
                        <tbody id="clientsdouteux">
                            <?php
                            foreach($clientsdouteux as $row){
                                $date = !empty($row['date']) ? new DateTime($row['date']) : new DateTime();
                                $irrecouvrableouinon = htmlspecialchars($row['irrecouvrable']);
                                $creancesTTC = $row['creancesTTC'];
                                $creancesirrecouvrablesht = $row['creancesirrecouvrablesht'];
                                $creancesirrecouvrablestva = $row['creancesirrecouvrablestva'];
                                $creancesdouteusesttc = $row['creancesdouteusesttc'];
                                $creancesdouteusesht = $row['creancesdouteusesht'];
                                $provisionsTaux = $row['provisionsTaux'];
                                $provisionsmontant = $row['provisionsmontant'];
                                $provisionsanterieures = $row['provisionsanterieures'];
                                $dotations = $row['dotations'];
                                $reprises = $row['reprises'];
                            if ($irrecouvrableouinon == "oui" && ($provisionsanterieures > $provisionsmontant)){
                                echo '<tr><td>'.$date->format('d F Y').'</td><td>'.htmlspecialchars($row['nom']).'</td><td>'.number_format($creancesTTC, 2, ',', ' ').'</td><td>'.number_format($creancesTTC, 2, ',', ' ').'</td><td>'.number_format($creancesirrecouvrablesht, 2, ',', ' ').'</td><td>'.number_format($creancesirrecouvrablestva, 2, ',', ' ').'</td><td>'.''.'</td><td>'.''.'</td><td>'.''.'</td><td>'.''.'</td><td>'.number_format($provisionsanterieures, 2, ',', ' ').'</td><td>'.''.'</td><td>'.number_format($reprises, 2, ',', ' ').'</td></tr>';
                            }elseif ($irrecouvrableouinon == "oui" && ($provisionsanterieures < $provisionsmontant)){
                                echo '<tr><td>'.$date->format('d F Y').'</td><td>'.htmlspecialchars($row['nom']).'</td><td>'.number_format($creancesTTC, 2, ',', ' ').'</td><td>'.number_format($creancesTTC, 2, ',', ' ').'</td><td>'.number_format($creancesirrecouvrablesht, 2, ',', ' ').'</td><td>'.number_format($creancesirrecouvrablestva, 2, ',', ' ').'</td><td>'.''.'</td><td>'.''.'</td><td>'.''.'</td><td>'.''.'</td><td>'.number_format($provisionsanterieures, 2, ',', ' ').'</td><td>'.number_format($dotations, 2, ',', ' ').'</td></tr>';
                            }elseif ($irrecouvrableouinon == "non" && ($provisionsanterieures > $provisionsmontant)){
                                echo '<tr><td>'.$date->format('d F Y').'</td><td>'.htmlspecialchars($row['nom']).'</td><td>'.number_format($creancesTTC, 2, ',', ' ').'</td><td>'.number_format($creancesTTC, 2, ',', ' ').'</td><td>'.''.'</td><td>'.''.'</td><td>'.number_format($creancesdouteusesttc, 2, ',', ' ').'</td><td>'.number_format($creancesdouteusesht, 2, ',', ' ').'</td><td>'.htmlspecialchars($row['provisionsTaux']).'</td><td>'.number_format($provisionsmontant, 2, ',', ' ').'</td><td>'.number_format($provisionsanterieures, 2, ',', ' ').'</td><td>'.''.'</td><td>'.number_format($reprises, 2, ',', ' ').'</td></tr>';
                            }else {
                                echo '<tr><td>'.$date->format('d F Y').'</td><td>'.htmlspecialchars($row['nom']).'</td><td>'.number_format($creancesTTC, 2, ',', ' ').'</td><td>'.number_format($creancesTTC, 2, ',', ' ').'</td><td>'.''.'</td><td>'.''.'</td><td>'.number_format($creancesdouteusesttc, 2, ',', ' ').'</td><td>'.number_format($creancesdouteusesht, 2, ',', ' ').'</td><td>'.htmlspecialchars($row['provisionsTaux']).'</td><td>'.number_format($provisionsmontant, 2, ',', ' ').'</td><td>'.number_format($provisionsanterieures, 2, ',', ' ').'</td><td>'.number_format($dotations, 2, ',', ' ').'</td></tr>';
                        }
                    }
                        ?>
                        </tbody>
                        <div id="totaux">
                            <?php
                        $response1=$bdd->query('SELECT SUM(creancesTTC) AS creancesTTC, SUM(creancesirrecouvrablesht) AS creancesirrecouvrablesht, SUM(creancesirrecouvrablestva) AS creancesirrecouvrablestva, SUM(creancesdouteusesttc) AS creancesdouteusesttc, SUM(creancesdouteusesht) AS creancesdouteusesht, SUM(provisionsmontant) AS provisionsmontant, SUM(provisionsanterieures) AS provisionsanterieures, SUM(dotations) AS dotations, SUM(reprises) AS reprises FROM clientsdouteux GROUP BY date_enregistrement ORDER BY date_enregistrement ASC');
                        $totaux=$response1->fetchAll();
                        if (!empty($totaux)){
                            foreach($totaux as $total){
                                $totalcreancesTTC = $total['creancesTTC'];
                                $totalcreancesirrecouvrablesht = $total['creancesirrecouvrablesht'];
                                $totalcreancesirrecouvrablestva = $total['creancesirrecouvrablestva'];
                                $totalcreancesdouteusesttc = $total['creancesdouteusesttc'];
                                $totalcreancesdouteusesht = $total['creancesdouteusesht'];
                                $totalprovisionsmontant = $total['provisionsmontant'];
                                $totalprovisionsanterieures = $total['provisionsanterieures'];
                                $totaldotations = $total['dotations'];
                                $totalreprises = $total['reprises'];
                                echo '<tr><td colspan = 2 style="background:grey;">'.'</td><td>'.number_format($totalcreancesTTC, 2, ',', ' ').'</td><td>'.number_format($totalcreancesTTC, 2, ',', ' ').'</td><td>'.number_format($totalcreancesirrecouvrablesht, 2, ',', ' ').'</td><td>'.number_format($totalcreancesirrecouvrablestva, 2, ',', ' ').'</td><td>'.number_format($totalcreancesdouteusesttc, 2, ',', ' ').'</td><td>'.number_format($totalcreancesdouteusesht, 2, ',', ' ').'</td>><td style="background:grey;">'.'</td><td>'.number_format($totalprovisionsmontant, 2, ',', ' ').'</td><td>'.number_format($totalprovisionsanterieures, 2, ',', ' ').'</td><td>'.number_format($totaldotations, 2, ',', ' ').'</td><td>'.number_format($totalreprises, 2, ',', ' ').'</td></tr>';
                            }
                        }
                        ?>
                        </div>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
