<!DOCTYPE html>
<html>
<head>
    <link rel = "stylesheet" href = "./RLroh.css">
    <style>
    body {
        background-color: rgba(228, 208, 255, 150);
    }

    .staff {
        width: 100%;
        height: 100%;
        margin: 20px auto;
        display : flex;
        justify-content : space-between;
    }

    .liste-remplacants {
        display: flex;
        flex-direction: column;
    }

    .coach {
        width: 120px;
        height: 150px;
        border: 2px solid black;
        background-image: url("Beastmode.jpg");
        text-align: center;
        background-size: 100% 100%;
        margin-bottom: 1.2em;
    }
    .terrain {
        width: 900px;
        height: 600px;
        background-image:url("terrainfinal.PNG");
        background-size: 100% 100%;
        position: relative;
        margin: auto;
    }

    .joueur1 {
        width: 120px;
        height: 150px;
        border: 2px solid black;
        background-image: url("vatira.jpg");
        text-align: center;
        position: absolute;
        left : 70%;
        top : 20%;
        background-size: 100% 100%;
    }

    .joueur2 {
        width: 120px;
        height: 150px;
        border: 2px solid black;
        background-image: url("MonkeyMoon.jpg");
        text-align: center;
        position: absolute;
        left : 20%;
        top : 20%;
        background-size: 100% 100%;

    }

    .joueur3 {
        width: 120px;
        height: 150px;
        border: 2px solid black;
        background-image: url("Beastmode.jpg");
        text-align: center;
        position: absolute;
        left : 44%;
        top : 45%;
        background-size: 100% 100%;
    }

    .titre-coach {
        text-align : right;
        font-size : 50px;
        margin-bottom : 100%;


    }


    .remplacants {
        width: 150px;
        height: 200px;
        border: 2px solid black;
        background-image: url("Vatira.jpg");
        text-align: center;
        background-size: 100% 100%;
        margin-bottom : 1.2em ;
        margin-left : 10em ; 
    }

    .nom-joueur{
        background-color :rgba(0, 0, 0, 0.76);
        color : #ffffff;
        margin-top : 110%;
    }

    .aligne{
    display: flex;
    justify-content: space-between;
    width: 100%;
    border-radius: 50px;
    }

    .textecoach {
        margin-left : 20px;
    }

    .texterempl {
        margin-right : 100px;
    }


    .Joueurstous{
        display: flex;
        Width: 100%;
        flex-wrap : wrap;
    }
</style>


<title>Listes des joueurs</title>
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
<body>

<h1><div class = 'h-titre'>
Listes des joueurs
</div></h1>
<?php

?>
              

                        <div class="Joueurstous">
                        <?php 
                        for ($i=0; $i < 30; $i++) { 
                            echo '<div class="remplacants">
                                <p class="nom-joueur">Remplaçant 1</p>
                            </div>';
                        }
                        ?>
                        </div>
                            




</body>

</html>

