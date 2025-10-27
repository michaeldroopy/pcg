<?php
require_once('bdd_connect.php');

// 1. Vider la table balance avant de recalculer
$bdd->exec("TRUNCATE TABLE balance");

// 2. Récupérer toutes les écritures, triées par compte et date
$stmt = $bdd->query("
    SELECT e.numerocompte, e.date_operation, e.journal, e.libelle_comptable, e.debit, e.credit, p.libelle_plan
    FROM ecriturescomptables e
    LEFT JOIN plancomptable p ON e.numerocompte = p.numerocompte
    ORDER BY e.numerocompte, e.date_operation
");
$ecritures = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Initialiser les totaux généraux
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
    <title>Comptabilité - Grand livre</title>
    <script src="../js/jquery.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="../js/script.js"></script>
    <style>
        thead tr th {
            position: sticky;
            top: 0;
            background: #f0f0f0;
            z-index: 2;
        }
    </style>
</head>
<body>
<?php require_once('menu.php'); ?>
<div id="grandlivre" class="container">
    <h1 style="font-size:25px;text-align:center;color:black;">Grand livre</h1>
    
    <div class="row">
        <div class="col-sm-12">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr style="background:#f0f0f0;font-weight:bold;">
                        <th>Date</th>
                        <th>Journal</th>
                        <th>Libellé</th>
                        <th style="text-align:right">Débit</th>
                        <th style="text-align:right">Crédit</th>
                        <th style="text-align:right">Solde</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $currentCompte = null;
                    $libelleCompte = '';
                    $totalDebitCompte = 0;
                    $totalCreditCompte = 0;
                    $solde = 0;

                    foreach ($ecritures as $ecriture) {
                        $compte = $ecriture['numerocompte'];

                        // Si on change de compte → afficher le sous-total précédent et insérer dans balance
                        if ($currentCompte !== null && $compte !== $currentCompte) {
                            // Insertion du solde du compte dans balance
                            $insert = $bdd->prepare("
                                INSERT INTO balance (numerocompte, libelle_plan, soldedebiteur, soldecrediteur)
                                VALUES (:num, :lib, :debit, :credit)
                            ");
                            $insert->execute([
                                ':num' => $currentCompte,
                                ':lib' => $libelleCompte,
                                ':debit' => $totalDebitCompte,
                                ':credit' => $totalCreditCompte
                            ]);

                            // Afficher le sous-total
                            echo "<tr style='font-weight:bold;background:#f9f9f9;'>
                                    <td colspan='3'>Sous-total compte {$currentCompte}</td>
                                    <td align='right'>" . number_format($totalDebitCompte, 2, ',', ' ') . "</td>
                                    <td align='right'>" . number_format($totalCreditCompte, 2, ',', ' ') . "</td>
                                    <td align='right'>";
                                        if ($totalDebitCompte > $totalCreditCompte) {
                                            echo "Solde débiteur : " . number_format($totalDebitCompte - $totalCreditCompte, 2, ',', ' ');
                                        } elseif ($totalCreditCompte > $totalDebitCompte) {
                                            echo "Solde créditeur : " . number_format($totalCreditCompte - $totalDebitCompte, 2, ',', ' ');
                                        } else {
                                            echo "Soldé";
                                        }
                            echo        "</td>
                                  </tr>";

                            // Reset pour le compte suivant
                            $totalDebitCompte = 0;
                            $totalCreditCompte = 0;
                            $solde = 0;
                        }

                        // Si nouveau compte → afficher son en-tête
                        if ($compte !== $currentCompte) {
                            $libelleCompte = $ecriture['libelle_plan'] ?? '';
                            echo "<tr style='background:#e0e0e0;font-weight:bold;'>
                                    <td colspan='6'>Compte {$compte} - {$libelleCompte}</td>
                                  </tr>";
                            $currentCompte = $compte;
                        }

                        $debit = (float)$ecriture['debit'];
                        $credit = (float)$ecriture['credit'];

                        $totalDebitCompte += $debit;
                        $totalCreditCompte += $credit;
                        $solde += $debit - $credit;

                        $totalDebitGeneral += $debit;
                        $totalCreditGeneral += $credit;

                        // Conversion date format JJ/MM/AAAA
                        $dateFr = (new DateTime($ecriture['date_operation']))->format('d/m/Y');

                        echo "<tr>
                                <td>{$dateFr}</td>
                                <td>" . htmlspecialchars($ecriture['journal']) . "</td>
                                <td>" . htmlspecialchars($ecriture['libelle_comptable']) . "</td>
                                <td align='right'>" . number_format($debit, 2, ',', ' ') . "</td>
                                <td align='right'>" . number_format($credit, 2, ',', ' ') . "</td>
                                <td align='right'>" . number_format($solde, 2, ',', ' ') . "</td>
                              </tr>";
                    }

                    // Dernier compte : insérer son solde + afficher sous-total
                    if ($currentCompte !== null) {
                        $insert = $bdd->prepare("
                            INSERT INTO balance (numerocompte, libelle_plan, soldedebiteur, soldecrediteur)
                            VALUES (:num, :lib, :debit, :credit)
                        ");
                        $insert->execute([
                            ':num' => $currentCompte,
                            ':lib' => $libelleCompte,
                            ':debit' => $totalDebitCompte,
                            ':credit' => $totalCreditCompte
                        ]);

                        echo "<tr style='font-weight:bold;background:#f9f9f9;'>
                                <td colspan='3'>Sous-total compte {$currentCompte}</td>
                                <td align='right'>" . number_format($totalDebitCompte, 2, ',', ' ') . "</td>
                                <td align='right'>" . number_format($totalCreditCompte, 2, ',', ' ') . "</td>
                                <td align='right'>";
                                    if ($totalDebitCompte > $totalCreditCompte) {
                                        echo "Solde débiteur : " . number_format($totalDebitCompte - $totalCreditCompte, 2, ',', ' ');
                                    } elseif ($totalCreditCompte > $totalDebitCompte) {
                                        echo "Solde créditeur : " . number_format($totalCreditCompte - $totalDebitCompte, 2, ',', ' ');
                                    } else {
                                        echo "Soldé";
                                    }
                        echo        "</td>
                              </tr>";
                    }

                    // TOTAL GENERAL
                    echo "<tr style='font-weight:bold;background:#d9edf7;'>
                            <td colspan='3'>TOTAL GENERAL</td>
                            <td align='right'>" . number_format($totalDebitGeneral, 2, ',', ' ') . "</td>
                            <td align='right'>" . number_format($totalCreditGeneral, 2, ',', ' ') . "</td>
                            <td align='right'>";
                                if ($totalDebitGeneral > $totalCreditGeneral) {
                                    echo "Solde débiteur : " . number_format($totalDebitGeneral - $totalCreditGeneral, 2, ',', ' ');
                                } elseif ($totalCreditGeneral > $totalDebitGeneral) {
                                    echo "Solde créditeur : " . number_format($totalCreditGeneral - $totalDebitGeneral, 2, ',', ' ');
                                } else {
                                    echo "Soldé";
                                }
                    echo        "</td>
                          </tr>";
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
