
<?php include 'header.php'; ?>
<main>
<br>
<br>
<br>
<br>
<br>
    <br>
    <h1>ROYAL BEACH HOTEL</h1>
    <br>
    <br>
        <h1>TYPES DE CHAMBRE</h1>
        <div class="hotel">
            <img src="luxe2.jpg" alt="CHAMBRE" class="hotel-image">
            <div class="hotel-description">
                <p><strong>Chambre de Luxe spacieuse</strong> dans lequel il y est  inclus des équipements supplémentaires comme une télévision à écran plat plus grande,un coffre-fort, des articles de toilette de meilleure qualité, des peignoirs et des chaussons. <br>
            Luxueuse et sophistiquée, avec des matériaux de haute gamme, un design élégant .</p>
                <a href="formulaire.php" class="button">RESERVER</a> <br><br><div class="prix">Prix:110.000Fcfa</div>
            </div>
        </div>
        <div class="hotel">
            <img src="royalsuite.jpg" alt="CHAMBRE" class="hotel-image">
            <div class="hotel-description">
            <p><strong>Chambre de haute standing</strong> une pièce avec un lit très spacieuse comprenant plusieurs pièces dont un salon séparé une chambre à coucher et une kitchenette.
 <br> Inclut des équipements de haute gamme tels que des lits king-size,des salles de bains luxueuses avec baignoires et douches séparées, des machines à café de qualité,une terrasse ou un balcon <br>
Une décoration Luxueuse et sophistiquée, avec des matériaux de haute gamme, un design élégant et des œuvres d'art originales.</p>
                <a href="formulaire.php" class="button">RESERVER</a> <br><br><div class="prix">Prix:92.500Fcfa</div>
            </div>
        </div>
        <div class="hotel">
            <img src="suiteroyal.jpg" alt="CHAMBRE" class="hotel-image">
            <div class="hotel-description">
            <p><strong>Suite junior</strong> une pièce avec un lit dans lequel il y est  inclus des équipements de base comme une salle de bains privative un armoire et une chaise,
            une petite table de travail. 
            <br>Avec décoration simple et fonctionnelle, sans fioritures excessives.</p>
                <a href="formulaire.php" class="button">RESERVER</a> <br><br><div class="prix">Prix:120.000Fcfa</div>
            </div>
        </div>
        <div class="hotel">
            <img src="standroyal.jpg" alt="CHAMBRE" class="hotel-image">
            <div class="hotel-description">
            <p><strong>Chambre Standard</strong> une pièce avec deux lits dans lequel il y est  inclus des équipements de base comme une salle de bains privative une armoire et une chaise.
            <br>parfois une petite table de travail.
            <br>Avec décoration simple et fonctionnelle, sans fioritures excessives.</p>
                <a href="formulaire.php" class="button">RESERVER</a> <br><br><div class="prix">Prix:80.000Fcfa</div>
            </div>
        </div>
        <div class="hotel">
            <img src="chambrevue1.jpg" alt="CHAMBRE" class="hotel-image">
            <div class="hotel-description">
            <p><strong>Chambre avec vue</strong> une pièce avec un lit dans lequel il y est  inclus des équipements de base comme une salle de bains privative une armoire et une chaise.
            <br>parfois une petite table de travail et présente une vue parfaite de la nature. 
            <br>Avec décoration simple et fonctionnelle, sans fioritures excessives.</p>
                <a href="formulaire.php" class="button">RESERVER</a> <br><br><div class="prix">Prix:75.000Fcfa</div>
            </div>
        </div>>
        <h1>SERVICES</h1>
        
        <div class="hotel">
            <img src="restaurantroyal.jpg" alt="SERVICE" class="hotel-image">
            <div class="hotel-description">
                <p><strong class="r">Un restaurant</strong> sur place proposant le petit déjeuner, et souvent des options pour le déjeuner et le dîner. <br>Menu simple mais varié, souvent avec des spécialités locales.</p>
            </div>
        </div>
        <div class="hotel">
            <img src="barroyal.jpg" alt="SERVICE" class="hotel-image">
            <div class="hotel-description">
                <p><strong class="r">Un bar</strong> de l'hôtel où les clients peuvent se détendre avec des boissons alcoolisées et non alcoolisées. <br>Ambiance conviviale.</p>
            </div>
        </div>
        <div class="hotel">
            <img src="piscineroyal.jpg" alt="SERVICE" class="hotel-image">
            <div class="hotel-description">
                <p><strong class="r">Une piscine</strong> à votre disposition pour vos loisirs</p>
            </div>
        </div>
        <div class="hotel">
            <img src="sportroyal.jpg" alt="SERVICE" class="hotel-image">
            <div class="hotel-description">
                <p><strong class="r">Salle de sport</strong> bien équipée avec des machines de cardio, des poids libres, et quelques appareils de musculation <br>Parfois des cours de fitness ou des entraîneurs disponibles</p>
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