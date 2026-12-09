<?php

$host = getenv('DB_HOST');
$dbname = getenv('DB_NAME');
$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->query(
        "SELECT id, contenu, created_at FROM messages ORDER BY id DESC"
    );

    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit("Erreur de connexion à la base de données.");
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Docker Web Stack</title>
</head>
<body>

    <h1>Docker Web Stack</h1>
    <p>Connexion PHP → MySQL réussie !</p>

    <h2>Messages enregistrés dans MySQL</h2>

    <?php foreach ($messages as $message): ?>
        <p>
            <?= htmlspecialchars($message['contenu']) ?>
            — <?= htmlspecialchars($message['created_at']) ?>
        </p>
    <?php endforeach; ?>

</body>
</html>
