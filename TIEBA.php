<?php include 'header.php'; ?>
<main>
<br>
<br>
<br>
<br>
<br>
    <br>
    <h1>HOTEL TIEBA</h1>
    <br>
    <br>
        <h1>TYPES DE CHAMBRE</h1>
        <div class="hotel">
            <img src="stand.jpeg" alt="CHAMBRE" class="hotel-image">
            <div class="hotel-description">
            <p><strong>Chambre Standard</strong> une pièce avec un lit dans lequel il y est  inclus des équipements de base comme une salle de bains privative une armoire et une chaise.
            <br>parfois une petite table de travail. 
            <br>Avec décoration simple et fonctionnelle, sans fioritures excessives.</p>
                <a href="formulaire.php" class="button">RESERVER</a> <br><br><div class="prix">Prix:30.000Fcfa</div>
            </div>
        </div>
        <div class="hotel">
            <img src="PALAC.jpg" alt="CHAMBRE" class="hotel-image">
            <div class="hotel-description">
            <p><strong>Chambre Standard</strong> une pièce avec deux lits dans lequel il y est  inclus des équipements de base comme une salle de bains privative une armoire et une chaise.
            <br>parfois une petite table de travail. 
            <br>Avec décoration simple et fonctionnelle, sans fioritures excessives.</p>
                <a href="formulaire.php" class="button">RESERVER</a> <br><br><div class="prix">Prix:60.000Fcfa</div>
            </div>
        </div>>
        <div class="hotel">
            <img src="triple1.jpg" alt="CHAMBRE" class="hotel-image">
            <div class="hotel-description">
                <p> <strong>Chambre Triple</strong> composé de trois lits simples. 
<br>Équipée de Télévision, armoire, table de chevet, bureau. Salle de bain privée avec douche ou baignoire. Parfois, des équipements de base comme un sèche-cheveux et des articles de toilette.
<br>Confort standard avec des matelas de qualité moyenne. Décoration simple</p>
                <a href="formulaire.php" class="button">RESERVER</a> <br><br><div class="prix">Prix:70.000Fcfa</div>
            </div>
        </div>
        
        <h1>SERVICES</h1>
        
        <div class="hotel">
            <img src="RESTAU.jpg" alt="SERVICE" class="hotel-image">
            <div class="hotel-description">
                <p><strong class="r">Restauration</strong> : Petit déjeuner continental simple inclus ou en supplément. <br>Rarement un restaurant sur place, mais parfois des partenariats avec des restaurants locaux pour des repas</p>
            </div>
        </div>
        <<div class="hotel">
            <img src="barroyal.jpg" alt="SERVICE" class="hotel-image">
            <div class="hotel-description">
                <p><strong class="r">Un bar</strong> de l'hôtel où les clients peuvent se détendre avec des boissons alcoolisées et non alcoolisées. <br>Ambiance conviviale.</p>
            </div>
        </div>
        <div class="hotel">
            <img src="sport1.jpg" alt="SERVICE" class="hotel-image">
            <div class="hotel-description">
                <p><strong class="r">Salle de sport</strong> : Offrant des équipements de base comme des tapis de course, des vélos d'exercice, et quelques poids libres</p>
            </div>
        </div>
        <div class="hotel">
            <img src="tiebaconference.jpeg" alt="SERVICE" class="hotel-image">
            <div class="hotel-description">
                <p><strong class="r">Salle de conférence</strong> Très bien équipée.</p>
            </div>
        </div>
    </main>
        <?php include 'footer.php'; ?>
<style>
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
.prix
{
    font-size: 40px;
    color: blueviolet;
}
strong
{
    color: brown;
}
.r
{
    color: blue;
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


 body {
    font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
}

h1 {
    text-align: center;
    margin-top: 20px;
}

.hotel {
    display: flex;
    align-items: center;
    margin: 20px auto;
    padding: 20px;
    max-width: auto;
    background-color: antiquewhite;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.hotel-image {
    width: 700px;
    height: 650px;
    margin-right: 20px;
    border-radius: 8px;

}

.hotel-description {
flex: 1;
}

.hotel-description h3 {
margin: 0 0 10px 0;
}

.hotel-description p {
margin: 0 0 20px 0;
font-size: 30px;
}

.button {
display: inline-block;
padding: 10px 20px;
background-color: #333;
color: #fff;
text-decoration: none;
border-radius: 5px;
text-align: center;
}

.button
{
background-color: #555;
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