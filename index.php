<?php include 'header.php'; ?>
<main>
<br>
<br>
<br>
<br>
<div class="text">
				<h1>Bienvenue sur notre site  des hôtels du Burkina Faso. Vous trouverez sans aucun doute ce que vous cherchez alors faites votre choix. </span>
					<em> BURKINA HOTEL la reférence des hôtels</em>.
				</h1>
				<div class="img">
					<img src="BHOTEL.jpg" width="700px" height="600px">

				</div>
		    </div>
            </main>
	<?php include 'footer.php'; ?>
    
<style>
	body {
    font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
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

.img {
    width: 700px;
    height: 650px;
    margin-right: 20px;
    border-radius: 8px;

}


h1 {
margin: 0 0 20px 0;
font-size: 45px;
flex: 1;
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
    
}

.logo img {
    width: 80px;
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