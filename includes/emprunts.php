<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/carousel.css">
    <title>Comptabilité</title>
    <script src="../js/jquery.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script type="text/javascript">
        function CalculerSIG() {
        }

    </script>
</head>

<body>
<?php
require_once('menu.php');
?>
    <div id="sig">
        <div class="container">
            <h1 style="font-size:25px;text-align:center;color:black;">Tableau des soldes intermédiaires de gestion</h1>
            <h6 style="text-align:center;color:black;">Système développé</h6>
            <form name="sig" action="#" method="POST">
            <input type="button" value="Calculer" onclick="CalculerSIG();">
            <button id="ajax-button">Envoyer</button>
                <table>
                    <thead>
                        <tr>
                            <th colspan="2">Produits (Colonne 1)</th>
                            <th colspan="2">Charges (Colonne 2)</th>
                            <th colspan="2">Soldes intermédiaires (Colonne 1 - Colonne 2)</th>
                        </tr>
                    </thead>
                    <tbody>
                       
                    </tbody>
                </table>
            </form>
        </div>
    </div>
    <script type="application/javascript" src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/script.js"></script>
</body>

</html>
