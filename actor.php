<?php
require_once 'db.php';

header('Content-Type: application/xml; charset=utf-8');

$actor = $_GET['actor'] ?? '';

$sql = "
    SELECT f.name, f.date, f.country, f.director
    FROM film f
    JOIN film_actor fa ON f.ID_FILM = fa.FID_Film
    JOIN actor a ON a.ID_Actor = fa.FID_Actor
    WHERE CONVERT(a.name USING utf8mb4) = :actor
    ORDER BY f.name
";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':actor', $actor, PDO::PARAM_STR);
$stmt->execute();

$films = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>";
echo "<films>";

foreach ($films as $film) {
    echo "<film>";
    echo "<name>" . htmlspecialchars($film['name']) . "</name>";
    echo "<date>" . htmlspecialchars($film['date']) . "</date>";
    echo "<country>" . htmlspecialchars($film['country']) . "</country>";
    echo "<director>" . htmlspecialchars($film['director']) . "</director>";
    echo "</film>";
}

echo "</films>";
?>