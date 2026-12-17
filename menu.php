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
// Coupe la connexion à la fin pour éviter de surcharger le système de BDD.

$vf = mysqli_query($conn, "SELECT nom FROM compte where '".$_COOKIE['email']."' = email");
$usr = mysqli_fetch_assoc($vf);
mysqli_close($conn);
?>


<body>
    <h1>
        <div class = 'h-titre'>
            Rocket League Manager
        </div>
    </h1>
    <h3>
        <div class = "club">
            <?php
                echo $usr["nom"];
            ?>
        </div>
    </h3>
    <br><br><br><br><br>
    <div id = "page">
        <div class = "tableau">
            <div class = "h-colonnehaut">
                Tableau de bord
            </div>
            <a class = "h-colonnebas" href = "calendrier.php"> Calendrier </a>       
            <a class = "h-colonnebas" href = "stat.php"> Statistiques </a>         
            <a class = "h-colonnebas" href = "carrière.php"> Carrière </a> 
    </div>

    <div class = "tableau">
        <div class = "h-colonnehaut">
            Gestion du club
        </div>
        <a class = "h-colonnebas" href = "equipe.php"> Equipe </a>       
        <a class = "h-colonnebas" href = "entrainement.php"> Entrainement </a>         
        <a class = "h-colonnebas" href = "competition.php"> Competition </a>
            
    </div>


    <div class = "tableau">
        <div class = "h-colonnehaut">
            Gestion de l'organisation
        </div>
        <a class = "h-colonnebas" href = "recrutement.php" >  Recrutement </a>       
        <a class = "h-colonnebas" href = "média-communauté.php" >  Média et communauté </a>       
        <a class = "h-colonnebas" href = "paramètres.php"> Paramètres </a>
    </div>
</div>

<br><br><br>


</body>

</html>

