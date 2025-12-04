<?php
session_start();

header('Content-Type: application/json');

if (isset($_POST['kommentar']) && isset($_POST['receptID']) && isset($_SESSION['AnvändarID'])) {
    $kommentar = trim($_POST['kommentar']);
    $receptID = $_POST['receptID'];
    $AnvändarID = $_SESSION['AnvändarID'];

    if (!empty($kommentar)) {
        
        $dbs = new SQLite3("./db/Individuella-recept.db");

        $stmt = $dbs->prepare("INSERT INTO 'Kommentar' (kommentar, AnvändarID, receptID) VALUES (:kommentar, :AnvändarID, :receptID)");
        $stmt->bindParam(':kommentar', $kommentar, SQLITE3_TEXT);
        $stmt->bindParam(':AnvändarID', $AnvändarID, SQLITE3_INTEGER);
        $stmt->bindParam(':receptID', $receptID, SQLITE3_INTEGER);


        if ($stmt->execute()) {
            $dbs->close();
            echo json_encode(['status' => 'success']);
        } else {
            $dbs->close();
            echo json_encode(['status' => 'error', 'message' => 'Din kommentar gick inte att publicera']);
        }
        
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Kommentaren får inte vara tom']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Din kommentar gick inte att publicera']);
}
?>
