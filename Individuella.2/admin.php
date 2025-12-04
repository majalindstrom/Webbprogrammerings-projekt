<?php 
include 'header.php'; 

$inloggad = false;
$admin = false;

if (isset($_SESSION['användarnamn'])) {
    $inloggad = true;
    $användarnamn = $_SESSION['användarnamn'];

    $db = new SQLite3("./db/Individuella-recept.db");
    $stmt = $db->prepare("SELECT Admin FROM Användare WHERE användarnamn = :användarnamn");
    $stmt->bindValue(':användarnamn', $användarnamn, SQLITE3_TEXT);
    $result = $stmt->execute();

    $row = $result->fetchArray(SQLITE3_ASSOC);

    if ($row && $row['Admin'] == 1) {
        $admin = true;
    }

    $result->finalize();
    $db->close();
}

if (!$admin) {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <title>Redigiera Recept</title>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="./css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                <h2>Redigera Recept</h2>
                <div class="timeline">
                    <?php
                    $inloggadID = $_SESSION['AnvändarID'];
                    $db = new SQLite3("./db/Individuella-recept.db");

                    $query = "SELECT Recept.*, COUNT(GilladeRecept.AnvändarID) as user_count 
                              FROM Recept 
                              LEFT JOIN GilladeRecept ON Recept.ReceptID = GilladeRecept.ReceptID
                              GROUP BY Recept.ReceptID";

                    $result = $db->query($query);

                    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                        echo '<div class="recept-box">';
                        if (!empty($row['bild'])) {
                            $imageData = $row['bild'];
                            $imageBase64 = base64_encode($imageData);
                            $imageSrc = 'data:image/jpeg;base64,' . $imageBase64;
                            echo '<img src="' . $imageSrc . '" alt="' . htmlspecialchars($row['rubrik']) . '">';
                        }
                        echo '<h2>' . htmlspecialchars($row['rubrik']) . '</h2>';
                        echo '<p>' . $row['user_count'] . ' gillar detta</p>';
                        echo '<button class="delete-button" data-recept-id="' . htmlspecialchars($row['ReceptID']) . '">Radera</button>';
                        echo '</div>';
                    }
                    $db->close();
                    ?>
                </div>
            </section>
        </main>
    </div>
    <script>
        $(document).ready(function() {
            $('.delete-button').click(function() {
                var receptID = $(this).data('recept-id');
                if (confirm('Är du säker på att du vill radera detta recept?')) {
                    $.ajax({
                        url: 'raderaRecept.php',
                        type: 'POST',
                        data: { receptID: receptID },
                        success: function(response) {
                            if (response === 'success') {
                                alert('Receptet raderat!');
                                location.reload();
                            } else {
                                alert('Misslyckades med att radera receptet.');
                            }
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>
