<!DOCTYPE html>
<html>
<head>
    <link rel = "stylesheet" href = "./RLroh.css">
<style>
    body{
        background-color:rgb(228, 208, 255);
    }
    .pre{
        display: flex;
        justify-content: center;
        font-size: 25px;
        text-align: center;
    }

    .pre p {
        margin-left: 10em;
        margin-right: 10em;
        border: groove blue 2px;
        border-radius:20px;
        background-color: #CFEDF4;
        padding: 1%;
    }
    .co{
        display: grid;
        font-size: 25px;
        text-align: center;
        margin-block-start: 30px;
        
        
    }
    
    button {
        background-color: rgba(148, 240, 145, 0.37);
        border-radius: 50px;
        font-size: 40px;
        padding: 1%;
    }
</style>
<title>Rocket League Manager</title>
</head>
<?php
$servername = 'localhost';
$username = "Roh";
$password = "RohRoh";
$database = "rocket";
$test = NULL;

$conn = mysqli_connect($servername, $username, $password, $database);
if($conn) {
	echo 'Connexion réussite !';
} else {
    // La fonction die, coupe le programme à cette ligne et n'execute pas le reste de la page
    die("Erreur : " . mysqli_connect_error());
}

if (isset($_POST['mdp']) && isset($_POST['email'])){

    $mdp = $_POST['mdp'];
    $email = $_POST['email'];
    $nom = $_POST['nom'];

    $requ2 = mysqli_query($conn, "SELECT email FROM compte WHERE email = '".$email."'");
    if(mysqli_num_rows($requ2) > 0) {
        $email_verif = mysqli_fetch_assoc($requ2);
        header("Location: accueil.php");
        exit();
    } else {
        $requ3 = mysqli_query($conn, "INSERT INTO compte (id, email, mdp, argent, logo, nom) VALUES (NULL, '".$email."', '".$mdp."', '5000', '0', '".$nom."')");
        if (!$requ3) {
            die("Erruer création compte :  " . mysqli_error($conn));
        }
         header("Location: accueil.php");
         exit();
    }

}

// Coupe la connexion à la fin pour éviter de surcharger le système de BDD.
mysqli_close($conn);
?>

<body>
    <div class= 'pre'>
        <?php
        echo "<p>Vous n'avez pas de compte ! <br>Veuillez créez votre compte ! Pour pouvoir jouer a Rocket League Manager !</p>";
        ?>
    </div>

    <div class= 'aligne'>
        <div class= 'co'>
            <form action="noc.php" method="post">  
                <input type="name" class="metcequetuveux" required name="nom" id="nom" placeholder="Nom du club"><br></p>
                <input type="email" class="metcequetuveux" required name="email" id="email" placeholder="E-mail"><br></p>
                <input type="password" class="metcequetuveux" required name="mdp" id="mdp" placeholder="Mot de passe "></p>
                <p><br><button  type="submit"><u>Se connecter</u> </button></p>
                <span><?php echo $test ?></span>
            </form>
        </div>  
    </div>
</body>
</html>