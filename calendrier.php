<!DOCTYPE html>
<html>
<head>
<link rel = "stylesheet" href = "./RLroh.css">

<title>Calendrier</title>
</head>
<?php
$servername = 'localhost';
$username = "Roh";
$password = "RohRoh";
$database = "rocket";
$datelimite = "datelimite";
$Nom = "Nom";


$conn = mysqli_connect($servername, $username, $password, $database);
if($conn) {
    echo 'Connexion réussite !';
} else {
    // La fonction die coupe le programme à cette ligne et n'exécute pas le reste de la page
    die("Erreur : " . mysqli_connect_error());
}  


$ressource = [];
$requ2 = mysqli_query($conn, "SELECT datelimite, Nom FROM tournois");
if ($requ2) { 
    $nombreligne = mysqli_num_rows($requ2);
    for ($i=0; $i < $nombreligne ; $i++) { 
        $ligne = mysqli_fetch_assoc($requ2);
        $ressource[] = [
            "id" => $i, 
            "title"  => $ligne["Nom"],
            "allDay" => true,
            "start" => $ligne["datelimite"]
        ];
    }
}
mysqli_close($conn);
?>



<body>




<h1><div class = 'h-titre'>Calendrier



</div></h1>
<br><br><br><br><br>
<div class ="a">
    <div id = "page">
        <div class = "tableau">
            <div id="calendar"></div>
        </div>
            
        <div class = "tableau">
            <div class = "h-colonnehaut">
                Futurs mercato
            </div>
            <a class = "h-colonnebas" href = "equipe2.php"><br><br> Du ... au ... <br><br></a>       
            <a class = "h-colonnebas" href = "entrainement.php"><br><br> Du ... au ... <br><br></a>         
            <a class = "h-colonnebas" href = "competition.php"><br><br> Du ... au ... <br><br></a>
        </div>

        <div class = "tableau">
            <div class = "h-colonnehaut">
                Futurs oppositions
            </div>
            <a class = "h-colonnebas" href = "recrutement.php" > <br><br>  (date) VS (equipe adverse) <br><br></a>       
            <a class = "h-colonnebas" href = "média-communauté.php" > <br><br> .../.../.... VS ...<br><br></a>       
            <a class = "h-colonnebas" href = "paramètres.php"> <br><br>.../.../.... VS ...<br></a>
        </div>
    </div>
</div>
<br><br><br>

</body>

</html>



  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/all/global.js"></script>

    <!-- THEME JS -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/themes/monarch/global.js"></script>

    <!-- STYLESHEETS -->
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/skeleton.css' rel='stylesheet' />
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/themes/monarch/theme.css' rel='stylesheet' />
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/themes/monarch/palettes/purple.css' rel='stylesheet' />



    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const calendarEl = document.getElementById("calendar");
        const calendar = new FullCalendar.Calendar(calendarEl, {
          initialView: "dayGridMonth",
          events: <?php echo json_encode($ressource); ?>
        });
        calendar.render();
      });
    </script>

