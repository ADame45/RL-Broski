<!DOCTYPE html>
<html>
<head>
    <link rel = "stylesheet" href = "./RLroh.css">

<title>Entrainements</title>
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
Entrainements
</div></h1>
<br><br><br><br><br>
<div id = "page">
    <div class = "tableau">
        <div class = "h-colonnehaut">
            Vitesse
        </div>
        <a class = "h-colonnebas" href = "#.php"><br> ... <br> +5 vitesse / 3min <br> <br> </a>       
        <a class = "h-colonnebas" href = "#.php"> <br>... <br> +10 vitesse / 15min <br><br>  </a>
        <a class = "h-colonnebas" href = "#.php"> <br>... <br> +15 vitesse / 30min <br> <br> </a>         
         
    </div>

    <div class = "tableau">
        <div class = "h-colonnehaut">
            Intelligence
        </div>
        <a class = "h-colonnebas" href = "#.php"><br> ... <br> +5 intelligence / 3min <br> <br> </a>        
        <a class = "h-colonnebas" href = "#.php"> <br>... <br> +10 intelligence / 15min <br><br>  </a>         
        <a class = "h-colonnebas" href = "#.php"> <br>... <br> +15 intelligence / 30min <br><br>  </a>
        
    </div>


    <div class = "tableau">
            <div class = "h-colonnehaut">
                Mécanique
            </div>
            <a class = "h-colonnebas" href = "#.php"><br> ... <br> +5 mécanique / 3min <br> <br> </a>       
            <a class = "h-colonnebas" href = "#.php"><br> ... <br> +10 mécanique / 15min <br> <br> </a>       
            <a class = "h-colonnebas" href = "#.php"><br> ... <br> +15 mécanique / 30min <br> <br> </a>
    </div>
</div>

<br><br><br>

</body>

</html>
