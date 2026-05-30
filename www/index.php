<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>INF.03 - Środowisko testowe</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; padding: 20px; }
        h1 { color: #2c3e50; }
        .box { background: #f4f4f4; padding: 15px; border-left: 4px solid #3498db; margin: 15px 0; }
        .ok { border-color: #27ae60; }
        .err { border-color: #e74c3c; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { padding: 8px 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #3498db; color: white; }
        code { background: #ecf0f1; padding: 2px 6px; border-radius: 3px; }
    </style>
</head>
<body>
    <h1>🎓 Środowisko INF.03 działa!</h1>

    <div class="box ok">
        <strong>PHP:</strong> <?php echo phpversion(); ?><br>
        <strong>Serwer:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?>
    </div>

    <h2>Test połączenia z bazą danych</h2>
    <?php
    $polaczenie = @new mysqli("mysql", "uczen", "uczen", "szkola");
    if ($polaczenie->connect_error) {
        echo '<div class="box err">Błąd: ' . $polaczenie->connect_error . '</div>';
    } else {
        echo '<div class="box ok">✅ Połączenie z bazą <code>szkola</code> nawiązane</div>';
        
        $wynik = $polaczenie->query("SELECT * FROM uczniowie");
        if ($wynik && $wynik->num_rows > 0) {
            echo '<h3>Tabela uczniowie:</h3><table><tr><th>ID</th><th>Imię</th><th>Nazwisko</th><th>Klasa</th></tr>';
            while ($w = $wynik->fetch_assoc()) {
                echo "<tr><td>{$w['id']}</td><td>{$w['imie']}</td><td>{$w['nazwisko']}</td><td>{$w['klasa']}</td></tr>";
            }
            echo '</table>';
        }
        $polaczenie->close();
    }
    ?>

    <h2>Dostęp do narzędzi</h2>
    <ul>
        <li><a href="http://localhost:8081" target="_blank">phpMyAdmin</a> (login: <code>root</code> / <code>root</code>)</li>
        <li>Strona PHP: <code>http://localhost:8080</code></li>
        <li>MySQL z hosta: <code>localhost:3306</code></li>
    </ul>

    <h2>Dane do połączenia w PHP</h2>
    <pre style="background:#2c3e50;color:#ecf0f1;padding:15px;border-radius:5px;">$db = new mysqli("mysql", "uczen", "uczen", "szkola");</pre>
    <p>⚠️ W kodzie PHP host to <code>mysql</code> (nazwa kontenera), NIE <code>localhost</code>!</p>
</body>
</html>
