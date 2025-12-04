<?php


 function AddUser($Användarnamn ,$Lösenord ,$Email ) {
    $db = new SQLite3("./db/Individuella-recept.db");
    $sql = "INSERT INTO 'Användare' (email, användarnamn, lösenord) VALUES (:email, :användarnamn, :lösenord)";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':email', $Email, SQLITE3_TEXT);
    $stmt->bindParam(':användarnamn', $Användarnamn, SQLITE3_TEXT) ;
    $stmt->bindParam (':lösenord', password_hash($Lösenord, PASSWORD_DEFAULT), SQLITE3_TEXT);

    if($stmt->execute()){
        $db->close(); 
        echo "Du är registrerad";
        return true;
    } else {
        $db->close ();
        echo "Du är inte registrerad";
        return false ;
    }
 }
 ?>
