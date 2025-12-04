<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (isset($_GET['receptID'])) {
    $receptID = $_GET['receptID'];

    $db = new SQLite3("./db/Individuella-recept.db");
    $stmt = $db->prepare("SELECT användare.användarnamn, kommentar.kommentar 
                          FROM kommentar 
                          JOIN användare ON kommentar.användarID = användare.användarID 
                          WHERE kommentar.receptID = :receptID 
                          ORDER BY kommentar.kommentarID");
    $stmt->bindValue(':receptID', $receptID, SQLITE3_INTEGER);
    $result = $stmt->execute();

    $kommentarer = [];
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $kommentarer[] = $row;
    }
    
    echo json_encode($kommentarer);
    $db->close();
}
?>
