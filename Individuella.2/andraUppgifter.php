<?php
include 'header.php';

if (!isset($_SESSION['användarnamn'])) {
    header("Location: inloggning.php");
    exit;
}

function validateUsername($username) {
    return strlen($username) > 3;
}

function validatePassword($password) {
    return strlen($password) > 7 && preg_match('/[0-9]/', $password) && preg_match('/[A-Z]/', $password) && preg_match('/[a-z]/', $password);
}

function Bytnamn() {
    $db = new SQLite3("./db/Individuella-recept.db");
    if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['form_type'] == 'ändra_användarnamn') {
        try {
            $nyttAnvändarnamn = $_POST['nytt_namn'];
            $inloggadID = $_SESSION['AnvändarID'];

            if (!validateUsername($nyttAnvändarnamn)) {
                echo "<script>alert('Användarnamnet måste vara minst 4 tecken långt.');</script>";
                return;
            }

            $checkQuery = "SELECT COUNT(*) as count FROM Användare WHERE användarnamn = :nyttAnvändarnamn";
            $checkStmt = $db->prepare($checkQuery);
            $checkStmt->bindValue(':nyttAnvändarnamn', $nyttAnvändarnamn, SQLITE3_TEXT);
            $checkResult = $checkStmt->execute();
            $row = $checkResult->fetchArray(SQLITE3_ASSOC);

            if ($row['count'] > 0) {
                echo "<script>alert('Användarnamnet är redan taget.');</script>";
                return;
            }

            $query = "UPDATE Användare SET användarnamn = :nyttAnvändarnamn WHERE AnvändarID = :inloggadID";
            $stmt = $db->prepare($query);
            $stmt->bindValue(':nyttAnvändarnamn', $nyttAnvändarnamn, SQLITE3_TEXT);
            $stmt->bindValue(':inloggadID', $inloggadID, SQLITE3_INTEGER);
            $stmt->execute();

            $_SESSION['användarnamn'] = $nyttAnvändarnamn;

            header("Location: profil.php");
            exit;
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}

function Bytlösenord() {
    $db = new SQLite3("./db/Individuella-recept.db");
    if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['form_type'] == 'ändra_lösenord') {
        try {
            $nyttLösen = $_POST['nytt_lösenord'];

            if (!validatePassword($nyttLösen)) {
                echo "<script>alert('Lösenordet måste vara längre än 8 tecken och bestå av minst en versal, en gemen och en siffra.');</script>";
                return;
            }

            $hashedPassword = password_hash($nyttLösen, PASSWORD_DEFAULT);
            $inloggadID = $_SESSION['AnvändarID'];
            $query = "UPDATE Användare SET lösenord = :nyttLösen WHERE AnvändarID = :inloggadID";
            $stmt = $db->prepare($query);
            $stmt->bindValue(':nyttLösen', $hashedPassword, SQLITE3_TEXT);
            $stmt->bindValue(':inloggadID', $inloggadID, SQLITE3_INTEGER);
            $stmt->execute();

            header("Location: profil.php");
            exit;
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['form_type']) && $_POST['form_type'] == 'ändra_användarnamn') {
        Bytnamn();
    } elseif (isset($_POST['form_type']) && $_POST['form_type'] == 'ändra_lösenord') {
        Bytlösenord();
    }
}
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <title>Ändra användarnamn</title>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="./css/style.css">
    <script src="andraUppgifter.js"></script>
</head>
<body>
    <header>
        <nav class="header-nav category-buttons">
            <button><a href="allaRecept.php">Alla recept</a></button>
            <button><a href="kategorier.php?kategoriID=1">Frukost</a></button>
            <button><a href="kategorier.php?kategoriID=2">Lunch</a></button>
            <button><a href="kategorier.php?kategoriID=3">Middag</a></button>
            <button><a href="kategorier.php?kategoriID=4">Efterrätt</a></button>
        </nav>
        <div class="search">
            <form action="search.php" method="GET">
                <input type="text" id="sök" name="sök" placeholder="Sök efter recept">
                <input type="submit" value="Sök">
            </form>
        </div>
    </header>
    <div class="container">
        <main>
            <section class="hero">
                <div class="profile-details">
                    <div class="namn">
                        <h2>Ändra användarnamn</h2>
                        <form method="post" action="<?php echo ($_SERVER["PHP_SELF"]); ?>" onsubmit="return usernameChecker()" class="profile-form">
                            <input type="hidden" name="form_type" value="ändra_användarnamn">
                            <label for="nytt_namn">Nytt användarnamn:</label>
                            <input type="text" id="nytt_namn" name="nytt_namn" required>
                            <input type="submit" value="Ändra användarnamn">
                        </form>
                    </div>

                    <div class="lösen">
                        <h2>Ändra lösenord</h2>
                        <form method="post" action="<?php echo ($_SERVER["PHP_SELF"]); ?>" onsubmit="return passwordChecker()" class="profile-form">
                            <input type="hidden" name="form_type" value="ändra_lösenord">
                            <label for="nytt_lösenord">Nytt lösenord:</label>
                            <input type="password" id="nytt_lösenord" name="nytt_lösenord" required>
                            <input type="submit" value="Ändra lösenord">
                        </form>
                    </div>
                </div>
            </section>
        </main>
        <?php include 'footer.php'; ?>
    </div>
</body>
</html>
