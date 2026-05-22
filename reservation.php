<?php
$hotelId = $_GET['hotel_id'] ?? null;
$hotels = [
    1 => 'Hôtel Paris',
    2 => 'Hôtel Lyon'
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réservation - Groupe Hôtelier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Réservation</h1>
        <nav>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="hotels.php">Nos Hôtels</a></li>
                <li><a href="reservation.php">Réservation</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h2>Formulaire de Réservation</h2>
        <form action="submit_reservation.php" method="post">
            <label for="hotel">Hôtel:</label>
            <select id="hotel" name="hotel_id">
                <?php foreach ($hotels as $id => $name): ?>
                    <option value="<?php echo $id; ?>" <?php if ($hotelId == $id) echo 'selected'; ?>><?php echo $name; ?></option>
                <?php endforeach; ?>
            </select>
            <br>
            <label for="name">Nom:</label>
            <input type="text" id="name" name="name" required>
            <br>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <br>
            <label for="checkin">Date d'arrivée:</label>
            <input type="date" id="checkin" name="checkin" required>
            <br>
            <label for="checkout">Date de départ:</label>
            <input type="date" id="checkout" name="checkout" required>
            <br>
            <input type="submit" value="Réserver">
        </form>
    </main>
    <footer>
        <p>&copy; 2024 Groupe Hôtelier. Tous droits réservés.</p>
    </footer>
</body>
</html>
