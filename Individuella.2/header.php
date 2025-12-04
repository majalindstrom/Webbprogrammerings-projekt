<?php
session_start();

$inloggad = false;
$admin = false;

if (isset($_SESSION['användarnamn'])) {
    $inloggad = true;
    $användarnamn = $_SESSION['användarnamn'];

    $db = new SQLite3("./db/Individuella-recept.db");
    $stmt = $db->prepare("SELECT Admin FROM Användare WHERE användarnamn = :användarnamn");
    $stmt->bindValue(':användarnamn', $användarnamn, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_ASSOC);

    if ($row && $row['Admin'] == 1) {
        $admin = true;
    }

    $result->finalize();
    $db->close();
}
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="utf-8">
    <title>Receptsamling</title>
    <link rel="stylesheet" type="text/css" href="./css/style.css">
</head>
<body>
<header>
    <h1><a href="index.php">Receptsamling</a></h1>
    <nav class="header-nav">
        <button onclick="location.href='nyttRecept.php'">Lägg till nytt recept</button>
        <button onclick="location.href='profil.php'">Profil</button>
        <?php if ($admin): ?>
            <button onclick="location.href='admin.php'">Admin</button>
        <?php endif; ?>
        <?php if ($inloggad): ?>
            <button onclick="location.href='loggaUt.php'">Logga ut</button>
        <?php else: ?>
            <button onclick="location.href='inloggning.php'">Logga in</button>
        <?php endif; ?>
    </nav>
</header>
</body>
</html>
