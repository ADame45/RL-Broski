<!DOCTYPE html>
<html>  
<head>
    <link rel = "stylesheet" href = "./RLroh.css">
<title>Recrutement</title>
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
// Coupe la connexion à la fin pour éviter de surcharger le système de BDD.
mysqli_close($conn);
?>


<body>

<h1><div class = 'h-titre'>
Recrutement
</div></h1>
<br><br><br><br><br>
<div id = "page">
    <div class = "tableau">
        <div class = "h-colonnehaut">
            Recherches
        </div>
        <a class = "h-colonnebas" href = "Listesjoueurs.php"> <br> Listes des joueurs<br> <br></a>       
        <a class = "h-colonnebas" href = "#.php"> <br> Filtres <br> <br></a>         
    </div>

    <div class = "tableau">
        <div class = "h-colonnehaut">
            Transferts
        </div>
        <a class = "h-colonnebas" href = "#.php"> <br> Offres <br> <br></a>       
        <a class = "h-colonnebas" href = "#.php"> <br> Négociations<br> <br> </a>         
        <a class = "h-colonnebas" href = "#.php"><br> Historique <br> <br></a>
        
    </div>


    <div class = "tableau">
            <div class = "h-colonnehaut">
                Effectif
    </div>
            <a class = "h-colonnebas" href = "#.php" > <br>  Joueurs possédés<br> <br> </a>       
            <a class = "h-colonnebas" href = "#.php" > <br>  Joueurs libres <br> <br></a>       
    </div>
</div>

<br><br><br>

</body>

</html>

