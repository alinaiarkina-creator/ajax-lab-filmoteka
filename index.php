<?php
require_once 'db.php';

$genres = $pdo->query("SELECT title FROM genre ORDER BY title")->fetchAll(PDO::FETCH_ASSOC);
$actors = $pdo->query("SELECT name FROM actor ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>AJAX Фільмотека</title>
</head>
<body>
    <h1>AJAX Фільмотека</h1>

    <h2>1. Пошук фільмів за жанром — HTML</h2>
    <select id="genre">
        <?php foreach ($genres as $genre): ?>
            <option value="<?= htmlspecialchars($genre['title']) ?>">
                <?= htmlspecialchars($genre['title']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button onclick="searchByGenre()">Шукати</button>

    <h2>2. Пошук фільмів за актором — XML</h2>
    <select id="actor">
        <?php foreach ($actors as $actor): ?>
            <option value="<?= htmlspecialchars($actor['name']) ?>">
                <?= htmlspecialchars($actor['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button onclick="searchByActor()">Шукати</button>

    <h2>3. Пошук фільмів за періодом — JSON</h2>
    Від:
    <input type="date" id="start_date" value="2000-01-01">
    До:
    <input type="date" id="end_date" value="2020-01-01">
    <button onclick="searchByPeriod()">Шукати</button>

    <hr>

    <h2>Результат:</h2>
    <div id="result"></div>

    <script>
        function searchByGenre() {
            const genre = document.getElementById('genre').value;

            fetch('genre.php?genre=' + encodeURIComponent(genre))
                .then(response => response.text())
                .then(data => {
                    document.getElementById('result').innerHTML = data;
                });
        }

        function searchByActor() {
            const actor = document.getElementById('actor').value;

            fetch('actor.php?actor=' + encodeURIComponent(actor))
                .then(response => response.text())
                .then(xmlText => {
                    const parser = new DOMParser();
                    const xml = parser.parseFromString(xmlText, 'application/xml');
                    const films = xml.getElementsByTagName('film');

                    let html = '<ul>';

                    for (let i = 0; i < films.length; i++) {
                        const name = films[i].getElementsByTagName('name')[0].textContent;
                        const date = films[i].getElementsByTagName('date')[0].textContent;
                        const country = films[i].getElementsByTagName('country')[0].textContent;
                        const director = films[i].getElementsByTagName('director')[0].textContent;

                        html += `<li>${name} — ${date}, ${country}, ${director}</li>`;
                    }

                    html += '</ul>';

                    document.getElementById('result').innerHTML = html;
                });
        }

        function searchByPeriod() {
            const start = document.getElementById('start_date').value;
            const end = document.getElementById('end_date').value;

            fetch('period.php?start_date=' + encodeURIComponent(start) + '&end_date=' + encodeURIComponent(end))
                .then(response => response.json())
                .then(data => {
                    let html = '<ul>';

                    data.forEach(film => {
                        html += `<li>${film.name} — ${film.date}, ${film.country}, ${film.director}</li>`;
                    });

                    html += '</ul>';

                    document.getElementById('result').innerHTML = html;
                });
        }
    </script>
</body>
</html>