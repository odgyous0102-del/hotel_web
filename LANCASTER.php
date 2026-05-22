<?php include 'header.php'; ?>
<main>
<br>
<br>
<br>
<br>
<br>
    <br>
    <h1>HOTEL LANCASTER</h1>
    <br>
    <br>
        <h1>TYPES DE CHAMBRE</h1>
        <div class="hotel">
            <img src="lancht.jpg" alt="CHAMBRE" class="hotel-image">
            <div class="hotel-description">
            <p><strong>Chambre de haut standing</strong> très spacieuse comprenant plusieurs pièces dont un salon séparé une chambre à coucher et une kitchenette.
 <br> Il y est inclut des équipements de haute gamme tels que des lits king-size,des salles de bains luxueuses avec baignoires et douches séparées, des machines à café de qualité, une terrasse ou un balcon <br>
Une décoration Luxueuse et sophistiquée, avec des matériaux de haute gamme, un design élégant et des œuvres d'art originales.</p>
                <a href="formulaire.php" class="button">RESERVER</a> <br><br><div class="prix">Prix: 100.000Fcfa</div>
            </div>
        </div>
        <div class="hotel">
            <img src="luxelanc.jpg" alt="CHAMBRE" class="hotel-image">
            <div class="hotel-description">
                <p><strong>Chambre de Luxe spacieuse</strong> dans lequel il y est  inclus des équipements supplémentaires comme une télévision à écran plat plus grande,un coffre-fort, des articles de toilette de meilleure qualité, des peignoirs et des chaussons. <br>
            Luxueuse et sophistiquée, avec des matériaux de haute gamme, un design élégant .</p>
                <a href="formulaire.php" class="button">RESERVER</a><br><br><div class="prix">Prix:120.000Fcfa</div>
            </div>
        </div>
        <div class="hotel">
            <img src="chambrevue3.jpg" alt="CHAMBRE" class="hotel-image">
            <div class="hotel-description">
            <p><strong>Chambre avec vue</strong> une pièce avec deux lits dans lequel il y est  inclus des équipements de base comme une salle de bains privative une armoire et une chaise.
            <br>parfois une petite table de travail et présente une vue parfaite de la nature. 
            <br>Avec décoration simple et fonctionnelle, sans fioritures excessives.</p>
                <a href="formulaire.php" class="button">RESERVER</a> <br><br><div class="prix">Prix:90.000Fcfa</div>
            </div>
        </div>>
        <div class="hotel">
            <img src="standard2.jpg" alt="CHAMBRE" class="hotel-image">
            <div class="hotel-description">
            <p><strong>Chambre Standard</strong> une pièce avec un lit dans lequel il y est  inclus des équipements de base comme une salle de bains privative une armoire et une chaise.
            <br>parfois une petite table de travail ou un coin pour s'asseoir 
            <br>Avec décoration simple et fonctionnelle, sans fioritures excessives.</p>
                <a href="formulaire.php" class="button">RESERVER</a> <br><br><div class="prix">Prix:90.000Fcfa</div>
            </div>
        </div>
        
        <h1>SERVICES</h1>
        <div class="hotel">
            <img src="conferencelancs.jpg" alt="SERVICE" class="hotel-image">
            <div class="hotel-description">
                <p><strong class="r">Salle de conférence</strong>  Très bien équipée.</p>
            </div>
        </div>
        <div class="hotel">
            <img src="restlancs.jpeg" alt="SERVICE" class="hotel-image">
            <div class="hotel-description">
                <p><strong class="r"> Restauration</strong> : Plusieurs options de restauration, y compris un restaurant principal avec un menu complet pour tous les repas, plusieurs restaurants avec différentes cuisines (locale, internationale, gastronomique).</p>
            </div>
        </div>
        <div class="hotel">
            <img src="barlancs.jpg" alt="SERVICE" class="hotel-image">
            <div class="hotel-description">
                <p><strong class="r">Bar</strong> : Un ou plusieurs bars, y compris un bar principal et un bar lounge .Proposant une grande variété de boissons et ambiance sophistiquée.</p>
            </div>
        </div>
        <div class="hotel">
            <img src="sportluxe.webp" alt="SERVICE" class="hotel-image">
            <div class="hotel-description">
                <p><strong class="r">Salle de sport</strong> : Très bien équipée avec une large gamme de machines de cardio, de musculation, et de poids libres. Espace spacieux et moderne, souvent avec des fenêtres offrant une vue. Cours de fitness, entraîneurs personnels.</p>
            </div>
        </div>
        <div class="hotel">
            <img src="pisclancs.jpeg" alt="SERVICE" class="hotel-image">
            <div class="hotel-description">
                <p><strong class="r">Une piscine</strong> à votre disposition pour vos loisirs</p>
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
 
	
 }</style>