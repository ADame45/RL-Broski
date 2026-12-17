
<head>
    <title>L'histoire de Rocket League</title>
    <meta charset="UTF-8">
    <style>
        .align-titre {
            text-align: center;
        }
    </style>


   <a href="https://s1.qwant.com/thumbr/474x266/2/0/bc4e66a1e5f5c9e0b5d23eed218093776ac49da393f748783ce916d7257cb2/OIP.dA6jN1q-UDNfZEJsVSfFkAHaEK.jpg?u=https%3A%2F%2Ftse.mm.bing.net%2Fth%2Fid%2FOIP.dA6jN1q-UDNfZEJsVSfFkAHaEK%3Fr%3D0%26pid%3DApi&q=0&b=1&p=0&a=0" class="banderole" target="_blank">
</a>

<!--
Source - https://stackoverflow.com/q/40679804
-->

<div class = "banderole">





</div>
<style>.banderole {
    width: 100%;
    height: 35%;

    transform: rotate(90);
    transform-origin: center;

    background-image: url("https://s1.qwant.com/thumbr/474x266/2/0/bc4e66a1e5f5c9e0b5d23eed218093776ac49da393f748783ce916d7257cb2/OIP.dA6jN1q-UDNfZEJsVSfFkAHaEK.jpg?u=https%3A%2F%2Ftse.mm.bing.net%2Fth%2Fid%2FOIP.dA6jN1q-UDNfZEJsVSfFkAHaEK%3Fr%3D0%26pid%3DApi&q=0&b=1&p=0&a=0");
    background-size: cover;
    background-position: 72.5% 42.5% ;
    border-radius: 170px;


}
</style>

</head>


<body>

    <h1 class="align-titre"> Comment Rocket League peut être si divertissant ?</h1>

    <h2>Introduction</h2>

    <p>
        Du joueur avec le meilleur rang au joueur avec le moins bon.
    </p>
</body>

<?php
$servername = 'localhost';
$username = "Roh";
$password = "RohRoh";
$database = "Roh_base_de_données";

$conn = mysqli_connect($servername, $username, $password, $database);


$rang = mysqli_query($conn, "SELECT id, rang FROM rang ORDER BY id");
$plateforme = mysqli_query($conn, "SELECT id, plateforme FROM plateforme ORDER BY id");
?>
<form action="./ROH.php" method="post">
    <label for="pseudo">Votre pseudo :
    <input name="pseudo" id="pseudo" type="text">

    <label for="prénom">Votre prénom :
    <input name="prénom" id="prenom" type="text">

    <select name="rang" id="rang" required>
        <option value="">--Veuillez indiquez votre rang--</option>
        <?php
            if($rang) {
                for ($i=0; $i < mysqli_num_rows($rang); $i++) { 
                    $ligne = mysqli_fetch_array($rang, MYSQLI_ASSOC);
                    echo "<option value='" . $ligne['id'] . "'>" . $ligne['rang'] . "</option>";
                }
            }
?>
</select>
   <select name="plateforme" id="plateforme" required>
        <option value="">--Veuillez indiquez votre plateforme--</option>
        <?php
            if($plateforme) {
                for ($i=0; $i < mysqli_num_rows($plateforme); $i++) { 
                    $ligne = mysqli_fetch_array($plateforme, MYSQLI_ASSOC);
                    echo "<option value='" . $ligne['id'] . "'>" . $ligne['plateforme'] . "</option>";
                }
            }
?>
</select>

    <button  type="submit">Valider </button>
</form> 

</html>
<style>
    body {
        background: #B28BC0
    }

    button {
        background-color: green;
        border-radius: 50px;
    }
    input[type=text] {
         background-color:#CFEDF4;
        border-radius: 20px;
    }
</style>