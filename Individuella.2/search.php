<?php 
include 'header.php'; 
?>

<!DOCTYPE html>
<html lang="sv">

<head>
    <title>Sökresultat</title>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="./css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <header>
        <nav class="header-nav">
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
                <h2>Sökresultat</h2>
                <div class="timeline">
                    <?php
                    if (isset($_GET['sök'])) {
                        $sökOrd = $_GET['sök'];

                        function Search($term)
                        {
                            $db = new SQLite3("./db/Individuella-recept.db");
                            $stmt = $db->prepare("SELECT Recept.*
                                                  FROM Recept 
                                                  WHERE rubrik = :search OR rubrik LIKE '%' || :search || '%'
                                                  ORDER BY ReceptID");
                            $stmt->bindValue(':search', $term, SQLITE3_TEXT);
                            $result = $stmt->execute();
                            return $result;
                        }

                        $sökResultat = Search($sökOrd);

                        if ($sökResultat->fetchArray()) {
                            $sökResultat->reset();
                            while ($row = $sökResultat->fetchArray()) {
                                echo '<a href="receptinfo.php?receptID=' . $row['ReceptID'] . '"><div class="recept-box">';
                                $imageData = $row['bild'];
                                $imageBase64 = base64_encode($imageData);
                                $imageSrc = 'data:image/jpeg;base64,' . $imageBase64;
                                echo '<img src="' . $imageSrc . '" alt="' . $row['rubrik'] . '">';
                                echo '<h2>' . $row['rubrik'] . '</h2>';
                                echo '</div></a>';
                            }
                        } else {
                            echo '<p>Inga recept hittades</p>';
                        }
                    }
                    ?>
                </div>
                <nav class="secondary-nav">
                    <button onclick="goBack()">Tillbaka</button>
                    <script>
                        function goBack() {
                            window.history.back();
                        }
                    </script>
                </nav>
            </section>
        </main>
        <?php include 'footer.php'; ?>
    </div>
</body>
</html>
