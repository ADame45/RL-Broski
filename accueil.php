<head>
    <link rel = "stylesheet" href = "./RLroh.css">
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

if (isset($_POST['email']) && isset($_POST['mdp'])){
        $email = $_POST['email'];
        $mdp = $_POST['mdp'];

    $requ = mysqli_query($conn, "SELECT email FROM compte WHERE mdp = '".$mdp."' AND email = '".$email."' ");

mysqli_close($conn);

    if (mysqli_num_rows($requ)>0) {
        $utilisateur = mysqli_fetch_assoc($requ);
        setcookie('email', $email);
        $_COOKIES['email'] = $utilisateur['email'];
        header("Location: ./menu.php");
        exit;
     }   
    else{
        header("Location: ./noc.php");
        exit;
        }
   
}

?>

<!DOCTYPE html>
<html>

<title>Rocket League Manager</title>
</head>



<body>




    <div class= 'pre'>
<?php
echo "<p>Veuillez-vous connectez !</p>";
echo "<p>Bienvenue sur Rocket league Manager !<br>  Une vie où vous créez votre equipe<br>  pour les RLCS.</p>";
?>
</div>


<div class= 'aligne'>
    <div class= 'co'>
    <form action="./accueil.php" method="post">  
        <input type="email" class="metcequetuveux" required name="email" id="email" placeholder="E-mail"><br></p>
        <input type="password" class="metcequetuveux" required name="mdp" id="mdp" placeholder="Mot de passe "></p>
        <p><br><button  type="submit"><u>Se connecter</u> </button></p>
    </form>
    <form action="./noc.php" method="post"> 
    <p><button  type="submit"><u>   Nouveau ? Créez votre compte ici    </u> </button>
    </form>
    </div>

    <video class='image'  autoplay loop muted>
    <source src="anim.mp4"  type="video/mp4">
    </video>
    </div>
</div>

</body>

</html>

