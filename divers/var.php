<p>SELECT SUM(prix) AS prix_total FROM facture WHERE facture_id = 1</p>

<p>If IsNull(Me.Zone1) Or IsEmpty(Me.Zone1) Or RegularExpressionObject.test(Nz(Me.Zone2,"a")) = False Or IsEmpty(Me.Zone2) Or IsNull(Me.Zone2) Or RegularExpressionObject.test(Nz(Me.Zone3,"a")) = False Or IsEmpty(Me.Zone3p) Or IsNull(Me.Zone3) Then</p>

<script type="text/javascript">
    function bonjour() {
        var msg = new SpeechSynthesisUtterance();
        var voices = window.speechSynthesis.getVoices();
        if (typeof webkitSpeechRecognition !== 'undefined') msg.voice = voices[10];
        msg.voiceURI = 'native';
        msg.volume = 1;
        msg.rate = 1.3;
        msg.pitch = 1;
        msg.text = votre_text;
        msg.lang = "";
        msg.onend = function(e) {
            console.log('Finished');
        };
        speechSynthesis.speak(msg);
    }

</script>
<html>

<head>
    <meta charset="utf-8" />
</head>

<body>
    <?php
    if (
        isset($_POST['cap1'])
        AND isset($_POST['cap2'])
        AND isset($_POST['cap3'])
        AND isset($_POST['cap4'])
        AND isset($_POST['cap5'])
        AND ( isset($_POST['num_piece']) AND $_POST['num_piece'] != null )
    ) {
        $dsn = 'mysql:host=localhost';
        $user = 'root';
        $password = '';
         
        try {
            $bdd = new PDO('mysql:host=localhost;dbname=manipulation;charset=utf8', 'root', '');
            $dbh = new PDO($dsn, $user, $password);
            $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
      /**
<p>INSERT INTO table1 (colonne1, colonne2) SELECT col1, col2 FROM table 2</p>
   **/
        $requete = $bdd->prepare('INSERT INTO balance (soldedebiteur, soldecrediteur) SELECT compte, libelle_plan FROM plancomptable VALUES (:compte, :libelle_plan, :soldedebiteur, :soldecrediteur) ON DUPLICATE KEY UPDATE compte = :compte, libelle_plan = :libelle_plan, soldedebiteur = :soldedebiteur, soldecrediteur = :soldecrediteur');
        $requete->execute( array( 'compte' => $_POST['compte'], 'libelle_plan' => $_POST['libelle_plan'], 'soldedebiteur' => $_POST['soldedebiteur'], 'soldecrediteur' => $_POST['soldecrediteur']));
        $requete->closeCursor();
    } else {
        echo 'Veuillez préciser le numéro de la pièce';
    }
?>
</body>

</html>
<?php
try{
    $bdd=new PDO('mysql:host=localhost;dbname=pcg;charset=utf8', 'root','');
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);// afficher les erreurs php
}catch(Exception $e){
    die('Erreur :' . $e->getMessage());
}
//Sélection des numéros et noms de compte dans le plan comptable
$response = $bdd->query('SELECT * FROM plancomptable');
$plancomptable = $response->fetchAll();
$response->closeCursor();

//Sélection des écritures comptables correspondant au numéro de compte
$responses = $bdd->query('SELECT * FROM ecriturescomptables E INNER JOIN plancomptable B ON E.numerocompte = B.compte ORDER BY E.numerocompte, E.date_operation');
$ecritures = $responses->fetchAll();
setlocale(LC_ALL, ['fr_FR.UTF8','fra', 'french']);
$responses->closeCursor();

//Sélection des comptes et de leurs soldes respectifs
$response2 = $bdd->query('SELECT * FROM balance');
$balance = $response->fetchAll();
$response->closeCursor();

//Calcul des totaux débit et crédit et solde respectif
$response1=$bdd->query('SELECT SUM(debit) AS totaldebiteur, SUM(credit) AS totalcrediteur FROM ecriturescomptables');
$totaux=$response1->fetchAll();

/**
$req = $bdd->prepare('UPDATE balance SET compte = :compte, libelle_plan = :libelle_plan, $soldedebiteur = :$soldedebiteur, $soldecrediteur = :$soldecrediteur WHERE id = :id');
$req->execute(array(
	'compte' => $compte,
	'libelle_plan' => $libelle_plan,
	'$soldedebiteur' => $soldedebiteur,
	'$soldecrediteur' => $soldecrediteur
	));


foreach($balance as $row) // (on parcourt des résultats de la requête)
{
    $soldedebiteur = $ecriture['debit'] - $ecriture['credit'];
    $soldecrediteur = $ecriture['credit'] - $ecriture['debit'];
   ${$row['compte']} = $row['soldedebiteur']; // ce qui va donner un nom de variable du type $solde_160217
}


foreach( $balance as $row ) // (on parcourt des résultats de la requête)
{
    echo '$compte'.$row['numerocompte'], '&nbsp;=&nbsp;', $row['soldedebiteur']; 
}
**/
?>


L'enregistrement dans un fichier
<?php
        $fh = fopen('listevariables.php','a+'); // Ouverture d'un fichier en lecture/écriture, en le créant s'il n'existe pas.
        fwrite($fh); // On écrit.
        fclose($fh); // On ferme.
?>
http://oseox.fr/php/ecrire-fichier.html

<?php
function gen_one_to_three() {
    for ($i = 1; $i <= 969; $i++) {
        // Notez que $i est préservé entre chaque production de valeur.
        yield $i;
    }
}

$generator = gen_one_to_three();
foreach ($generator as $value) {
    echo '$compte'."$value\n".' = '.$value['soldedebiteur'].'<br>';
}
?>
http://talkerscode.com/webtricks/add-edit-and-delete-rows-from-table-dynamically-using-javascript.php/
Bon, on se calme... c'est qu'un forum.
Et tu abordes un problème complexe.
Ce que tu demandes correspond aux mots clés dont Célira t'a déjà parlé "variables dynamiques", ou variables variables ou méta variables.
On croit tous en avoir besoin à un moment donné, puis on se rend compte... que c'est une fausse bonne idée.
Je compte même t'expliquer pourquoi :

Alors on y va

Le mot clé le plus simple, c'est le double $$.

Je souhaite que mes variables s'affichent de la façon suivante : $numerocompte = $_POST['soldedebiteur'] ou $numerocompte = $_POST['soldecrediteur'] suivant le solde en question. numerocompte est à remplacer par le numéro de compte. Exemple : $411 = $_POST['soldedebiteur'].
Ici, ça donnerait
Code PHP : Sélectionner tout - Visualiser dans une fenêtre à part

$$numerocompte=$_POST['soldedebiteur'] ;

En gros ici, ton 114, devient $114 et vaudra... le solde débiteur... Au fait, au passage, débiteur ou créditeur, pourquoi tu n'appelles pas ça solde ?


J'aimerais afficher le résultat du foreach dans 2 autres fichiers.
Et c'est là, que tout le monde finit par se dire... mais si j'écrase DYNAMIQUEMENT (avec ma boucle foreach) une variable DYNAMIQUE, quel a été l'intérêt de la rendre dynamique ? Je vous le demande mon cher ?

Donc reste plutôt sur un bon tableau associatif qui conserve toutes tes infos, que tu mets en session pour être sûr de le garder dans toutes les pages de ton script...

ex en PDO bien sûr :
<?php
/**
session_start();
$sql='SELECT num_compte,solde
FROM ma_table';
$_SESSION['comptes']=$pdo->query($sql,PDO::FETCH_ASSOC);
echo '<pre>';
print_r($_SESSION['comptes']);
echo '</pre>';
?>
et ce tableau complet sera utilisable sur toutes tes pages avec la fameuse boucle foreach...
<?php
session_start();
if(empty($_SESSION['comptes']) || empty($_SESSION['user_compte'])){
   header('location:login.php');//perte de session a priori
}
foreach($_SESSION['comptes'] as $compte){
   if($compte['num_compte']==$_SESSION['user_compte']){
      echo 'Compte '.$compte['num_compte'].' => '.$compte['solde'];
   }
}**/
?>
PDO, une soupe et au lit !

//Sélection des écritures comptables correspondant au numéro de compte
$responses = $bdd->query('SELECT * FROM ecriturescomptables E INNER JOIN plancomptable B ON E.numerocompte = B.compte ORDER BY E.numerocompte, E.date_operation');
$ecritures = $responses->fetchAll();
setlocale(LC_ALL, ['fr_FR.UTF8','fra', 'french']);
$responses->closeCursor();
<?php/**
$debut = "2008-09-01";
$fin = "2009-01-31";
 
$sql = "SELECT paiements.id_paiement, paiements.date, paiements.montant, paiements.id_client, contacts.nom
FROM paiements
INNER JOIN contacts
ON paiements.id_client = contacts.id
WHERE paiements.date BETWEEN".$debut." AND ".$fin;
 
$r = mysql_query($sql);
 
if(mysql_num_rows($r)>0) {
?>
<table>
    <tr>
        <th>octobre</th>
        <th>novembre</th>
        <th>decembre</th>
        //...
    </tr>
    **/
    <html>

    <head>
        <meta charset="utf-8" />
    </head>

    <body>
        <?php
    if (
        isset($_POST['cap1'])
        AND isset($_POST['cap2'])
        AND isset($_POST['cap3'])
        AND isset($_POST['cap4'])
        AND isset($_POST['cap5'])
        AND ( isset($_POST['num_piece']) AND $_POST['num_piece'] != null )
    ) {
        $dsn = 'mysql:host=localhost';
        $user = 'root';
        $password = '';
         
        try {
            $bdd = new PDO('mysql:host=localhost;dbname=manipulation;charset=utf8', 'root', '');
            $dbh = new PDO($dsn, $user, $password);
            $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
         
        $requete = $bdd->prepare('
            INSERT INTO balance ( compte, libelle_plan, soldedebiteur, soldecrediteur )
            VALUES ( :compte, :libelle_plan, :soldedebiteur, :soldecrediteur )
            ON DUPLICATE KEY UPDATE
                compte = :compte,
                libelle_plan = :libelle_plan,
                soldedebiteur = :soldedebiteur,
                soldecrediteur = :soldecrediteur;');
        $requete->execute( array(
            'compte' => $compte,
            'libelle_plan' => $libelle_plan,
            'soldedebiteur' => $soldedebiteur,
            'soldecrediteur' => $soldecrediteur
        ));
        $requete->closeCursor();
    } else {
        echo 'Veuillez préciser le numéro de la pièce';
    }
?>
    </body>

    </html>

    <?php

$req = $bdd->prepare('SELECT * FROM ecriturescomptables E INNER JOIN plancomptable B ON E.numerocompte = B.compte ORDER BY E.numerocompte, E.date_operation WHERE numerocompte = ?');
$req->execute(array($dateoperation, $ecriture['journal'], $ecriture['libelle_plan'],$ecriture['debit'], $ecriture['credit']));

while ($donnees = $req->fetch()){
    if($debit < 0){
        echo '<tr><td>'.htmlspecialchars($donnees['journal']).'</td><td>'.utf8_encode(strftime('%d %B %Y', $dateoperation->format('U'))).'</td><td>'.htmlspecialchars($donnees['libelle_comptable']).'</td><td>'.''.'</td><td>'.number_format($credit, 2, ',', ' ').'</td></tr>';
        }else {
        echo '<tr><td>'.htmlspecialchars($donnees['journal']).'</td><td>'.utf8_encode(strftime('%d %B %Y', $dateoperation->format('U'))).'</td><td>'.htmlspecialchars($donnees['libelle_comptable']).'</td><td>'.number_format($debit, 2, ',', ' ').'</td><td>'.''.'</td></tr>';
        }
}
$req->closeCursor();

?>
    <?php
/* ------------------ CASE A COCHER ------------------ */
 
if (isset($_POST['champ'])) {
    echo '<div align="center"><font face="arial" size="4" color="red">Vous avez supprimer : </font></div> ';
 
	for ($i=0;$i<sizeof($_POST['champ']);$i++) {
 
	$champ[$i] = $_POST['champ'][$i];
	$numero_article = $_POST['champ'][$i];
 
	$query2 = mysql_query("SELECT Article FROM $nom_table WHERE Id='$numero_article'");
	$result_donnees2=mysql_fetch_assoc($query2);
	echo "<br/><b><div align='center'><font face='arial' size='4' color='red'>L'article  ' " . $result_donnees2["Article"] . " ' de la ligne  ' " . $_POST['champ'][$i] .  " '  ! </font></b> </b></div>";
 
	$query = 'DELETE FROM liste_comission_1 WHERE id = '. $champ[$i];
	$result = mysql_query($query)  or die('Erreur SQL ! '.$query.'<br/>'.mysql_error());
 
 
    }
}
 
 
?>
https://sushankpokharel.com.np/delete-multiple-records-from-mysql-in-php/
https://makitweb.com/delete-multiple-selected-records-with-php/
https://openclassrooms.com/forum/sujet/bouton-quot-supprimerquot-phpmysql-75976

https://www.phpzag.com/delete-multiple-rows-with-checkbox-using-jquery-php-mysql/

https://webdamn.com/create-editable-bootstrap-table-with-php-mysql/
<script>
$(document).ready(function(){
 
 $('#btn_delete').click(function(){
  
  if(confirm("Are you sure you want to delete this?"))
  {
   var id = [];
   
   $(':checkbox:checked').each(function(i){
    id[i] = $(this).val();
   });
   
   if(id.length === 0) //tell you if the array is empty
   {
    alert("Please Select atleast one checkbox");
   }
   else
   {
    $.ajax({
     url:'delete.php',
     method:'POST',
     data:{id:id},
     success:function()
     {
      for(var i=0; i<id.length; i++)
      {
       $('tr#'+id[i]+'').css('background-color', '#ccc');
       $('tr#'+id[i]+'').fadeOut('slow');
      }
     }
     
    });
   }
   
  }
  else
  {
   return false;
  }
 });
 
});
</script>