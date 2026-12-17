
<!DOCTYPE html>
<html>
<head>
    <title>Rocket League Manager</title>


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
    width: 120px;
    height: 150px;
    border: 2px solid black;
    background-image: url("Vatira.jpg");
    text-align: center;
    background-size: 100% 100%;
    margin-bottom : 1.2em ;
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
    margin-right : 20px;
}
</style>
</head>

<body>

<?php
$servername = "localhost";
$username = "Roh";
$password = "RohRoh";
$database = "rocket";

$conn = mysqli_connect($servername, $username, $password, $database);

if ($conn) {
    echo "Connexion réussie !";
} else {
    die("Erreur : " . mysqli_connect_error());
}

mysqli_close($conn);
?>
    
    
   
<h2 align="center">Nom du club</h2>
<h3 align="center">Note générale : .../100</h3>



<div class="staff">

    <div class="liste-remplacants">
        <h2>Remplaçants</h2>

        <div class="remplacants">
            <p class="nom-joueur">Remplaçant 1</p>
        </div>

        <div class="remplacants">
            <p class="nom-joueur">Remplaçant 2</p>
        </div>

        <div class="remplacants">
            <p class="nom-joueur">Remplaçant 3</p>
        </div>
    </div>
<div class="terrain">

    <div class="joueur1">
        <p class= "nom-joueur"> Joueur 1 </p>
    </div>

    <div class="joueur2">
        <p class= "nom-joueur"> Joueur 2 </p>
    </div>
    
    <div class="joueur3">
        <p class= "nom-joueur"> Joueur 3 </p>
    </div>
</div>


<div class = "#">
    <h2 style = "text-align : center;">Coach</h2>
    <div class="coach">
        
        <p class="nom-joueur">Coach</p>
    </div>
</div>

</div>



</body>
</html>
    