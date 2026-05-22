<?php include 'header.php'; ?>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
    <main>
        <h2>Formulaire de Réservation</h2>
        <div class="container">
        <h1>Réservation de chambre</h1>
        <form action="traitement.php" method="post">
            <label for="nom">Nom complet :</label>
            <input type="text" id="nom" name="nom" required>
			<br>
            <label for="date">Date d'arrivée :</label>
            <input type="date" id="date" name="date" required>
			<br>
            <label for="date">Date de départ  :</label>
            <input type="date" id="date" name="dated" required>
			<br>
            <label for="number">Nombre de personnes :</label>
            <input type="number" id="number" name="number" required>
			<br>
            <label for="email">Adresse e-mail :</label>
            <input type="email" id="email" name="email" required>
			<br>
            <label for="chambre">Type de chambre:</label>
            <select id="chambre" name="chambre">
                <option value="simple">Chambre simple</option>
                <option value="double">Chambre double</option>
                <option value="suite">Suite</option>
                <option value="Luxe">Luxe</option>
                <option value="Supérieure">Supérieure</option>
                <option value="Standard">Standard</option>
                <option value="Milieu de gamme">Milieu de gamme</option>
            </select>
            <input type="submit" value="Réserver">
        </form>
    </div>
    </main>
	<br>
	<br>
	<br>
    <?php include 'footer.php'; ?>

<style>
	body {
    font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    background-color: #f9f9f9;
}
h2{
    text-align: center;
    margin-top: 20px;
}
.container {
    max-width: 600px;
    margin: auto;
    padding: 100px;
    background-color: #d2c9c9;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}
input[type="text"], input[type="email"],input[type="date"], select
 {
    width: 90%;
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 3px;
}
input[type="number"]{
    width: 90%;
    padding: 15px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 3px;

}
input[type="submit"] 
{
    background-color: #007bff;
    color: #ffffff;
    border: none;
    padding: 10px 245px;
    border-radius: 3px;
    cursor: pointer;
    margin: O;

}
    header{
	display: flex;
	justify-content: space-between;
	align-items: center;
	height: 100px;
	box-shadow: 0px 0px 30px rgb(0, 0, 0);
    position: fixed; 
	top: 0;
    background-color:antiquewhite;
	border-radius: 10px;
	width: 100%;
	

}



 .navbar ul li{
 	text-decoration: none;
 	font-size: 18px;
 	color: rgb(255, 255, 255);
	display: flex;
	display: inline-block;
	padding: 1px 12px;
 }

 .navbar ul li a:hover {
 	color: #000000
 }

 .navbar hr{
 	width: 100%;
 	height: 3px;
 	background: #c831df;
 	margin-top: 10px;
 	border: 0;
 	border-radius: 10px;
 }

 .recherche{
 	border: 1px solid teal;
 	padding: 8px 8px;
 	border-radius: 43px;
 	display: flex;
 	align-items: center;
 }

 .recherche input{
 	border: 0;
 	outline: 0;
 	background: transparent;
 	width: 300px;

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
