
<!DOCTYPE html>
<head>
    <link rel = "stylesheet" href = "./RLroh.css">
<html>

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

    $requ = mysqli_query($conn, "SELECT email FROM compte WHERE mdp = '".$mdp."' AND email = '".$email."'");



    if (mysqli_num_rows($requ)>0) {
        $utilisateur = mysqli_fetch_assoc($requ);
        $_SESSION['email'] = $utilisateur['email'];
        mysqli_query($conn, "DELETE FROM compte WHERE compte.email = '".$email."' AND mdp = '".$mdp."'") ;
        header("Location: ./accueil.php");
        exit;
    }
mysqli_close($conn);   
}

?>
<title>Rocket League Manager</title>
</head>



<body>
<div class= 'pre'>
<?php
echo "<p>Suppression de compte</p>";
?>
</div>


<div class= 'aligne'>
    <div class= 'co'>
    <form action="./supp.php" method="post">  
        <input type="email" class="metcequetuveux" required name="email" id="email" placeholder="E-mail"><br></p>
        <input type="password" class="metcequetuveux" required name="mdp" id="mdp" placeholder="Mot de passe "></p>
        <p><br><button  type="submit"><u>Supprimer mon compte</u> </button></p>

</body>

</html>

