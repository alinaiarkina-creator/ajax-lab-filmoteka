<?php
require_once 'db.php';

$genre = $_GET['genre'] ?? '';

$sql = "
    SELECT f.name, f.date, f.country, f.director
    FROM film f
    JOIN film_genre fg ON f.ID_FILM = fg.FID_Film
    JOIN genre g ON g.ID_Genre = fg.FID_Genre
    WHERE CONVERT(g.title USING utf8mb4) = :genre
    ORDER BY f.name
";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':genre', $genre, PDO::PARAM_STR);
$stmt->execute();

$films = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($films) {
    echo "<ul>";
    foreach ($films as $film) {
        echo "<li>" .
            htmlspecialchars($film['name']) . " — " .
            htmlspecialchars($film['date']) . ", " .
            htmlspecialchars($film['country']) . ", " .
            htmlspecialchars($film['director']) .
        "</li>";
    }
    echo "</ul>";
} else {
    echo "Фільми не знайдено";
}
?>