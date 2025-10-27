<?php
require_once('bdd_connect.php');

// Récupérer toutes les lignes de la table balance
$stmt = $bdd->query("SELECT numerocompte, libelle_plan, soldedebiteur, soldecrediteur
    FROM balance
    ORDER BY numerocompte
");
$balances = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Totaux généraux
$totalDebitGeneral = 0;
$totalCreditGeneral = 0;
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
    <title>Comptabilité - Balance</title>
    <script src="../js/jquery.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="../js/script.js"></script>
    <style>
        thead th {
            position: sticky;
            top: 0;
            background: #f0f0f0;
            z-index: 2;
            text-align: center;
        }
        .solde {
            text-align: center !important; /* Forcer centrage */
        }
    </style>
</head>
<body>
<?php require_once('menu.php'); ?>
<div id="balance" class="container">
    <h1 style="font-size:25px;text-align:center;color:black;">Balance générale</h1>
    
    <div class="row">
        <div class="col-sm-12">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr style="font-weight:bold;">
                        <th>Numéro de compte</th>
                        <th>Libellé du compte</th>
                        <th class="solde">Solde débiteur</th>
                        <th class="solde">Solde créditeur</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($balances as $balance): 
                        $debit = (float)$balance['soldedebiteur'];
                        $credit = (float)$balance['soldecrediteur'];
                        $totalDebitGeneral += $debit;
                        $totalCreditGeneral += $credit;
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($balance['numerocompte']) ?></td>
                            <td><?= htmlspecialchars($balance['libelle_plan']) ?></td>
                            <td class="solde">
                                <?= $debit > 0 ? number_format($debit, 2, ',', ' ') : '' ?>
                            </td>
                            <td class="solde">
                                <?= $credit > 0 ? number_format($credit, 2, ',', ' ') : '' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <!-- Total général -->
                    <tr style="font-weight:bold;background:#d9edf7;">
                        <td colspan="2">TOTAL GENERAL</td>
                        <td class="solde">
                            <?= $totalDebitGeneral > 0 ? number_format($totalDebitGeneral, 2, ',', ' ') : '' ?>
                        </td>
                        <td class="solde">
                            <?= $totalCreditGeneral > 0 ? number_format($totalCreditGeneral, 2, ',', ' ') : '' ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
// Récupérer toutes les lignes de la balance
$stmt = $bdd->query("
    SELECT numerocompte, soldedebiteur, soldecrediteur
    FROM balance
    ORDER BY numerocompte
");
$balances = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Chemin du fichier de sortie
$fichier = __DIR__ . "/variables_comptes.php";

// Vider le fichier et mettre l'ouverture PHP
file_put_contents($fichier, "<?php\n");

// Générer les variables PHP
foreach ($balances as $balance) {
    $compte = preg_replace('/\D/', '', $balance['numerocompte']); // garder seulement les chiffres
    $debit = (float)$balance['soldedebiteur'];
    $credit = (float)$balance['soldecrediteur'];

    // Solde brut (positif ou négatif)
    $solde = $debit - $credit;

    // Écrire dans le fichier
    $ligne = "\${$compte} = {$solde};\n";
    file_put_contents($fichier, $ligne, FILE_APPEND);
}

// Fermer le fichier PHP
file_put_contents($fichier, "?>", FILE_APPEND);
?>
</body>
</html>
