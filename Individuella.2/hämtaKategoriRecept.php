<?php
session_start();

$db = new SQLite3("./db/Individuella-recept.db");

if (isset($_GET['kategoriID'])) {
    $kategoriID = intval($_GET['kategoriID']);
    $query = "SELECT Recept.*, COUNT(GilladeRecept.AnvändarID) as user_count 
              FROM Recept 
              LEFT JOIN GilladeRecept ON Recept.ReceptID = GilladeRecept.ReceptID
              WHERE Recept.kategoriID = :kategoriID
              GROUP BY Recept.ReceptID 
              ORDER BY Recept.receptID";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':kategoriID', $kategoriID, SQLITE3_INTEGER);
} else {
    $query = "SELECT Recept.*, COUNT(GilladeRecept.AnvändarID) as user_count 
              FROM Recept 
              LEFT JOIN GilladeRecept ON Recept.ReceptID = GilladeRecept.ReceptID
              GROUP BY Recept.ReceptID 
              ORDER BY Recept.receptID";
    $stmt = $db->prepare($query);
}

$result = $stmt->execute();

while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $recipeUrl = 'receptinfo.php?receptID=' . htmlspecialchars($row['ReceptID']);
    echo '<div class="recept-box recipe-card" data-url="' . $recipeUrl . '">';
    if (!empty($row['bild'])) {
        $imageData = $row['bild'];
        $imageBase64 = base64_encode($imageData);
        $imageSrc = 'data:image/jpeg;base64,' . $imageBase64;
        echo '<img src="' . $imageSrc . '" alt="' . htmlspecialchars($row['rubrik']) . '">';
    }
    echo '<h2>' . htmlspecialchars($row['rubrik']) . '</h2>';
    echo '<p>' . $row['user_count'] . ' gillar</p>'; 
    echo '</div>';
}

$db->close();
?>
