<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['användarnamn'], $_POST['lösenord'], $_POST['email'])) {
        $användarnamn = trim($_POST['användarnamn']);
        $lösenord = trim($_POST['lösenord']);
        $email = trim($_POST['email']);
        
        $valideratResultat = validateRegistration($användarnamn, $lösenord, $email);
        if ($valideratResultat === true) {
            AddUser($användarnamn, $lösenord, $email);
        } else {
            header("Location: registrering.php?error=" . urlencode($valideratResultat));
            exit();
        }
    } else {
        header("Location: registrering.php?error=Alla fält måste fyllas i.");
        exit();
    }
} else {
    header("Location: registrering.php");
    exit();
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function passwordChecker($lösenord) {
    return (strlen($lösenord) > 7 && preg_match('/[A-Z]/', $lösenord) && preg_match('/[a-z]/', $lösenord) && preg_match('/\d/', $lösenord) && !preg_match('/\s/', $lösenord));
}

function usernameChecker($användarnamn) {
    return (strlen($användarnamn) > 3 && !preg_match('/\s/', $användarnamn));
}

function validateRegistration($användarnamn, $lösenord, $email) {
    if (!usernameChecker($användarnamn)) {
        return "Användarnamnet måste vara minst 4 tecken långt och får inte innehålla blanksteg";
    }
    if (!passwordChecker($lösenord)) {
        return "Lösenordet måste vara längre än 8 tecken, bestå av minst en versal, en gemen och en siffra, och får inte innehålla blanksteg";
    }
    if (!validateEmail($email)) {
        return "Ange en giltig emailadress";
    }
    return true;
}

function AddUser($Användarnamn, $Lösenord, $Email) {
    $db = new SQLite3("./db/Individuella-recept.db");

    $query = "SELECT * FROM 'Användare' WHERE email = :email OR användarnamn = :användarnamn";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $Email, SQLITE3_TEXT);
    $stmt->bindParam(':användarnamn', $Användarnamn, SQLITE3_TEXT);
    $result = $stmt->execute();

    if ($result->fetchArray()) {
        $db->close();
        $_SESSION['registered'] = false;
        header("Location: registrering.php?error=Användarnamnet eller e-posten är redan registrerad.");
        exit();
    }

    $sql = "INSERT INTO 'Användare' (email, användarnamn, lösenord) VALUES (:email, :användarnamn, :lösenord)";
    $stmt = $db->prepare($sql);
    $hashedPassword = password_hash($Lösenord, PASSWORD_DEFAULT); 
    $stmt->bindParam(':email', $Email, SQLITE3_TEXT);
    $stmt->bindParam(':användarnamn', $Användarnamn, SQLITE3_TEXT);
    $stmt->bindParam(':lösenord', $hashedPassword, SQLITE3_TEXT); 

    if ($stmt->execute()) {
        $_SESSION['registered'] = true;
        $_SESSION['email'] = $Email;
        $_SESSION['användarnamn'] = $Användarnamn;
        $_SESSION['lösenord'] = $hashedPassword;
        $_SESSION['AnvändarID'] = $db->lastInsertRowID(); 
        $db->close();
        header("Location: index.php?message=Du är nu registrerad");
        exit(); 
    } else {
        $db->close();
        header("Location: registrering.php?error=Ett fel inträffade, försök igen.");
        exit(); 
    }
}
?>

