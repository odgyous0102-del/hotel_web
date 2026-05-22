<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = ($_POST['nom']);
    $dateArrivee =($_POST['date']);
    $dateDepart =($_POST['dated']);
    $nombrePersonnes =($_POST['number']);
    $email =($_POST['email']);
    $typeChambre =($_POST['chambre']);

    if (empty($nom) || empty($dateArrivee) || empty($dateDepart) || empty($nombrePersonnes) || empty($email) || empty($typeChambre)) {
        echo "Tous les champs doivent être remplis.";
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Adresse email invalide.";
        exit;
    }
    if (strtotime($dateArrivee) > strtotime($dateDepart)) {
        echo "La date de départ doit être ultérieure à la date d'arrivée.";
        exit;
    }
    $data = "Nom: $nom\nDate d'arrivée: $dateArrivee\nDate de départ: $dateDepart\nNombre de personnes: $nombrePersonnes\nEmail: $email\nType de chambre: $typeChambre\n\n";
    $fichier = fopen("reservations.txt", "a");
    if ($fichier) {
        fwrite($fichier, $data);
        fclose($fichier);
        ?>
         <?php include 'header.php'; ?>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <div class="reservation">Votre réservation a été effectué avec succès</div>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <a href="hotel.php" class="button">Retour à nos hôtels</a>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <br>
         <?php include 'footer.php'; ?>

         <?php
        
    } else {
        echo "Erreur lors de l'ouverture du fichier.";
    }
} else {
    echo "Méthode de requête invalide.";
}
?>
<style>
	body
     {
    font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
}
.button {
margin-right: 50px;
padding: 30px;
background-color: #333;
color: #fff;
text-decoration: none;
border-radius: 5px;
margin: 40% ;
}

.reservation
{
    margin-top: 20px;
    text-align: center;
    font-size: 30px;
}
.text {
    display: flex;
    align-items: center;
    margin: 20px auto;
    padding: 20px;
    max-width: auto;
    background-color: antiquewhite;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 100px;
    box-shadow: 0px 0px 30px rgb(0, 0, 0);
    position: fixed; 
    top: 0;
    background-color: antiquewhite;
    border-radius: 10px;
    width: 100%;
    padding: 0 20px;
    box-sizing: border-box;
}
.logo img {
    width: 80px;
}

.navbar ul {
    list-style: none;
    display: flex;
    margin: 0;
    padding: 0;
}

.navbar ul li {
    margin: 0 15px;
}

.navbar ul li a {
    text-decoration: none;
    font-size: 18px;
    color: #000;
}

.navbar ul li a:hover {
    color: #000;
}

.recherche {
    border: 1px solid teal;
    padding: 8px 8px;
    border-radius: 43px;
    display: flex;
    align-items: center;
}

.recherche input {
    border: 0;
    outline: 0;
    background: transparent;
    width: 200px;
    margin-right: 10px;
}

.recherche img {
    cursor: pointer;
}

 #pieds
 {
	 background-color: antiquewhite;
	 background-repeat: no-repeat;
	 background-size: cover;
	 box-shadow: 0px 0px 30px rgb(0, 0, 0);
	 border-radius:10px;
	 display: flex;
	 /*display:flex;*/
 }
 #pied
 {
	 /*border:1px black solid;*/
	 display:flex;
	 margin-left:10px;
	 margin-right:10px;
	 margin-top:10px;
	 padding-bottom:1px;
	 border-radius:10px;
	
 }
 #creators
 {
	 /*border:1px black solid;*/
	 margin-left:10px;
	 margin-right:10px;
	 margin-top:10px;
	 border-radius:10px;
	
 }
 #liens
 {
	 /*border:1px black solid;*/
	 margin-left:100px;
	 margin-right:10px;
	 margin-top:10px;
	 border-radius:10px;
 }
 #contacts
 {
	 /*border:1px black solid*/
	 margin-left:100px;
	 margin-right:10px;
	 margin-top:10px;
	 border-radius:10px;
 
	
 }

</style>