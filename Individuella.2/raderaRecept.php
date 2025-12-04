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

if(!$admin){
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['receptID'])) {
        $receptID = $_POST['receptID'];

        $db = new SQLite3('./db/Individuella-recept.db');
        $stmt = $db->prepare('DELETE FROM Recept WHERE ReceptID = :receptID');
        $stmt->bindValue(':receptID', $receptID, SQLITE3_INTEGER);

        if ($stmt->execute()) {
            echo 'success';
        } else {
            echo 'error';
        }

        $db->close();
    }
}
?>
