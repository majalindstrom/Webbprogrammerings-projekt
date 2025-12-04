<?php
include 'header.php';

if (!isset($_SESSION['email'])) {
    header("Location: inloggning.php");
    exit;
} else {
    $email = $_SESSION['email'];
    $lösenord = $_SESSION['lösenord'];
    $användarnamn = $_SESSION['användarnamn'];
}
?>

<!DOCTYPE html>
<html lang="sv">

<head>
    <title>Profil</title>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="./css/style.css">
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
                <div class="profile-header">
                    <h2>Din profil</h2>
                </div>
                <div class="profile-details">
                    <p>Email: <?php echo $email; ?></p>
                    <p>Användarnamn: <?php echo $användarnamn; ?></p>
                </div>

                <div class="action-buttons">
                    <a href="nyttRecept.php">Lägg till nytt recept</a>
                    <a href="andraUppgifter.php">Ändra uppgifter</a>
                </div>

                <div class="recept-container">
                    <h2>Dina gillade recept</h2>
                    <div class="timeline">
                        <?php
                        $inloggadID = $_SESSION['AnvändarID'];
                        $db = new SQLite3("./db/Individuella-recept.db");

                        $query = "SELECT Recept.*, COUNT(GilladeRecept.AnvändarID) as user_count 
                            FROM Recept 
                            JOIN GilladeRecept ON Recept.ReceptID = GilladeRecept.ReceptID
                            WHERE GilladeRecept.AnvändarID = :inloggadID
                            GROUP BY Recept.ReceptID";

                        $stmt = $db->prepare($query);
                        $stmt->bindValue(':inloggadID', $inloggadID, SQLITE3_INTEGER);
                        $result = $stmt->execute();

                        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                            echo '<a href="receptinfo.php?receptID=' . htmlspecialchars($row['ReceptID']) . '"><div class="recept-box">';
                            if (!empty($row['bild'])) {
                                $imageData = $row['bild'];
                                $imageBase64 = base64_encode($imageData);
                                $imageSrc = 'data:image/jpeg;base64,' . $imageBase64;
                                echo '<img src="' . $imageSrc . '" alt="' . htmlspecialchars($row['rubrik']) . '" >';
                            }
                            echo '<h2>' . htmlspecialchars($row['rubrik']) . '</h2>';
                            if ($row['user_count'] !== null) {
                                echo '<p>' . $row['user_count'] . ' gillar detta</p>';
                            }
                            echo '</div></a>';
                        }
                        $db->close();
                        ?>
                    </div>
                </div>

                <div class="recept-container">
                    <h2>Dina recept</h2>
                    <div class="timeline">
                        <?php
                        $db = new SQLite3("./db/Individuella-recept.db");

                        $query = "SELECT * FROM Recept WHERE AnvändarID = :inloggadID ORDER BY ReceptID";
                        $stmt = $db->prepare($query);
                        $stmt->bindValue(':inloggadID', $inloggadID, SQLITE3_INTEGER);
                        $result = $stmt->execute();

                        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                            echo '<a href="receptinfo.php?receptID=' . htmlspecialchars($row['ReceptID']) . '"><div class="recept-box">';
                            if (!empty($row['bild'])) {
                                $imageData = $row['bild'];
                                $imageBase64 = base64_encode($imageData);
                                $imageSrc = 'data:image/jpeg;base64,' . $imageBase64;
                                echo '<img src="' . $imageSrc . '" alt="' . htmlspecialchars($row['rubrik']) . '" >';
                            }
                            echo '<h2>' . htmlspecialchars($row['rubrik']) . '</h2>';
                            echo '</div></a>';
                        }
                        $db->close();
                        ?>
                    </div>
                </div>
            </section>
        </main>
        <?php include 'footer.php'; ?>
    </div>
</body>

</html>
