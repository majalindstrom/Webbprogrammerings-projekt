<?php
include 'nyttRecept.php';

function AddRecipe($instruktioner, $ingredienser, $rubrik, $KategoriID, $bild, $AnvändarID) {
    if(empty($instruktioner) || empty($ingredienser) || empty($rubrik) || empty($KategoriID) || empty($bild) || empty($AnvändarID)) {
        echo "Alla fält måste fyllas i.";
        return false;
    }
    
    $dbs = new SQLite3("./db/Individuella-recept.db");
    $sql1 = "INSERT INTO 'Recept' (instruktioner, ingredienser, rubrik, KategoriID, bild, AnvändarID) VALUES (:instruktioner, :ingredienser, :rubrik, :KategoriID, :bild, :AnvändarID)";
    $stmt = $dbs->prepare($sql1);
    $stmt->bindParam(':instruktioner', $instruktioner, SQLITE3_TEXT);
    $stmt->bindParam(':ingredienser', $ingredienser, SQLITE3_TEXT);
    $stmt->bindParam(':rubrik', $rubrik, SQLITE3_TEXT);
    $stmt->bindParam(':KategoriID', $KategoriID, SQLITE3_TEXT);
    $stmt->bindParam(':bild', $bild, SQLITE3_BLOB);
    $stmt->bindParam(':AnvändarID', $AnvändarID, SQLITE3_TEXT);

    if ($stmt->execute()) {
        $dbs->close();
        echo "Ditt recept har publicerats!";
        return true;
    } else {
        $dbs->close();
        echo "Ditt recept gick inte att publicera";
        return false;
    }
}

if (isset($_SESSION['AnvändarID'])) {
    $AnvändarID = $_SESSION['AnvändarID'];
} else {
    header("Location: inloggning.php");
    exit;
}

if (isset($_FILES['bild']) && $_FILES['bild']['error'] === UPLOAD_ERR_OK) {
    $bild = file_get_contents($_FILES['bild']['tmp_name']);
} else {
    echo "Vänligen välj en bild till ditt recept.";
    exit;
}

AddRecipe($_POST['instruktioner'], $_POST['ingredienser'], $_POST['rubrik'], $_POST['kategoriID'], $bild, $_SESSION['AnvändarID']);

?>
