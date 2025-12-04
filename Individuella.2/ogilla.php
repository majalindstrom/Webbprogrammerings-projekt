<?php
session_start();

if (!isset($_SESSION['AnvändarID'])) {
    header("Location: inloggning.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $AnvändarID = $_SESSION['AnvändarID'];
    $ReceptID = $_POST['ReceptID'];
    $dbs = new SQLite3("./db/Individuella-recept.db");

    $sql = "DELETE FROM GilladeRecept WHERE AnvändarID = :AnvändarID AND ReceptID = :ReceptID";
    $stmt = $dbs->prepare($sql);
    $stmt->bindParam(':AnvändarID', $AnvändarID, SQLITE3_INTEGER);
    $stmt->bindParam(':ReceptID', $ReceptID, SQLITE3_INTEGER);

    if ($stmt->execute()) {
        $dbs->close();
        echo "<script>alert('Det gick att ogilla receptet');</script>";
        header("Location: index.php");
    } else {
        $dbs->close();
        echo "<script>alert('Det gick INTE att ogilla receptet');</script>";
        echo "<script>window.location.href = 'index.php';</script>";

    }
}
?>
