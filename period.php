<?php
require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');

$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';

$sql = "
    SELECT name, date, country, director
    FROM film
    WHERE date BETWEEN :start_date AND :end_date
    ORDER BY date
";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':start_date', $startDate, PDO::PARAM_STR);
$stmt->bindValue(':end_date', $endDate, PDO::PARAM_STR);
$stmt->execute();

$films = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($films, JSON_UNESCAPED_UNICODE);
?>