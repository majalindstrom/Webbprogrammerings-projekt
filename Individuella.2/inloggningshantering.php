<?php 

session_start();

$användarnamn = $_POST['användarnamn'];
$lösenord = $_POST['lösenord'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['användarnamn'], $_POST['lösenord'])) {
        $användarnamn = trim($_POST['användarnamn']);
        $lösenord = trim($_POST['lösenord']);
      
        $valideratResultat = validateLogin($användarnamn, $lösenord);
        if ($valideratResultat === true) {
            checkUser($användarnamn, $lösenord);
        } else {
            header("Location: inloggning.php?error=" . urlencode($valideratResultat));
            exit();
        }
    } else {
        header("Location: inloggning.php?error=Alla fält måste fyllas i.");
        exit();
    }
} else {
    header("Location: inloggning.php");
    exit();
}

function passwordChecker($lösenord) {
    return (strlen($lösenord) > 7 && preg_match('/[A-Z]/', $lösenord) && preg_match('/[a-z]/', $lösenord) && preg_match('/\d/', $lösenord) && !preg_match('/\s/', $lösenord));
}

function usernameChecker($användarnamn) {
    return (strlen($användarnamn) > 3 && !preg_match('/\s/', $användarnamn));
}

function validateLogin($användarnamn, $lösenord) {
    if (!usernameChecker($användarnamn)) {
        return "Användarnamnet måste vara minst 4 tecken långt och får inte innehålla blanksteg";
    }
    if (!passwordChecker($lösenord)) {
        return "Lösenordet måste vara längre än 8 tecken, bestå av minst en versal, en gemen och en siffra, och får inte innehålla blanksteg";
    }
    return true;
}

function checkUser($användarnamn, $lösenord) {
    $db = new SQLite3("./db/Individuella-recept.db");
    $sql = "SELECT * FROM Användare WHERE användarnamn = :användarnamn";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':användarnamn', $användarnamn, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray();

    if ($row) {
        $hash = $row['lösenord'];

        if (password_verify($lösenord, $hash)) {
            session_start();
            $_SESSION['email'] = $row['email'];
            $_SESSION['användarnamn'] = $row['användarnamn'];
            $_SESSION['lösenord'] = $row['lösenord'];
            $_SESSION['AnvändarID'] = $row['AnvändarID'];
      
            header("Location: index.php");
        } else {
            echo "<script>alert('Fel användarnamn eller lösenord');</script>";
            echo "<script>window.location.href = 'inloggning.php';</script>";
        }
        $db->close();
    } else {
        echo "<script>alert('Felaktigt användarnamn eller lösenord');</script>";
        echo "<script>window.location.href = 'inloggning.php';</script>";
        $db->close();
        exit;
    }
}
?>
