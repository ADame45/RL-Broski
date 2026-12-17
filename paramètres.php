<!DOCTYPE html>
<html>
<head>
    <link rel = "stylesheet" href = "./RLroh.css">
<title>Rocket League Manager</title>
</head>
<?php
$servername = 'localhost';
$username = "Roh";
$password = "RohRoh";
$database = "rocket";

$conn = mysqli_connect($servername, $username, $password, $database);
if($conn) {
	echo 'Connexion réussite !';
} else {
    // La fonction die, coupe le programme à cette ligne et n'execute pas le reste de la page
    die("Erreur : " . mysqli_connect_error());
}    


?>

<!DOCTYPE html>
<html>

<body>
    
<h1><div class = 'h-titre'>
Paramètres
</div></h1>
<br><br><br><br><br>
<div id = "page">
    <div class = "tableau">
                <a class = "h-colonnebas" href = "ROH" >  ROH </a>       
                <a class = "h-colonnebas" href = "ROH" >  ROH </a>       
                <a class = "h-colonnebas" href = "accueil.php"> Se déconnecter </a>
                <a class = "h-colonnebas" href = "supp.php"> Supprimer mon compte </a>
    </div> 
</div> 

</body>