<?php
$host = getenv('DB_HOST') ?: 'db';
$port = getenv('DB_PORT') ?: '5432';
$dbname = getenv('DB_NAME') ?: 'appdb';
$user = getenv('DB_USER') ?: 'app';
$password = getenv('DB_PASSWORD') ?: 'secret';

$dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', $host, $port, $dbname);

try {
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS demo_visits (" .
        "id SERIAL PRIMARY KEY, note TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)"
    );

    $note = 'Hello from PHP + PostgreSQL';
    $stmt = $pdo->prepare('INSERT INTO demo_visits(note) VALUES (?)');
    $stmt->execute([$note]);

    $countStmt = $pdo->query('SELECT COUNT(*) AS cnt FROM demo_visits');
    $count = $countStmt->fetch()['cnt'];

    $rowsStmt = $pdo->query('SELECT id, note, created_at FROM demo_visits ORDER BY id DESC LIMIT 3');
    $rows = $rowsStmt->fetchAll();

    echo '<h1>DB works</h1>';
    echo '<p>Inserted row: ' . htmlspecialchars($note) . '</p>';
    echo '<p>Total rows in table: ' . (int)$count . '</p>';
    echo '<ul>';
    foreach ($rows as $row) {
        echo '<li>#' . (int)$row['id'] . ' — ' . htmlspecialchars($row['note']) . ' at ' . htmlspecialchars($row['created_at']) . '</li>';
    }
    echo '</ul>';
} catch (PDOException $e) {
    echo '<h1>DB connection failed</h1>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
