<?php
include 'header.php';
if(!isset($_SESSION['email'])){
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
    <title>Nytt Recept</title>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="./css/style.css">
    <script src="nyttRecept.js" defer></script>
</head>
<body>
    <div class="container">
        <header>
            <nav class="header-nav">
                <button onclick="goBack()">Tillbaka</button>
                <script>
                    function goBack() {
                        window.history.back();
                    }
                </script>
            </nav>
        </header>
        <main>
            <section class="hero">
                <div class="nytt_recept">
                    <h1>Nytt Recept</h1>
                    <form name="nytt_recept" action="dbR.php" method="POST" onsubmit="return testRecept()" enctype="multipart/form-data">
                        <div>
                            <label for="rubrik">Receptets rubrik:</label><br>
                            <input type="text" name="rubrik" id="rubrik" placeholder="Välj ett namn på receptet">
                        </div>
                        <div>
                            <label>Lägg in en bild på din maträtt:</label><br>
                            <input type="file" name="bild" id="bild">
                        </div>
                        <div>
                            <label>Kategori</label>
                            <select name="kategoriID" id="kategoriID">
                                <?php
                                $db = new SQLite3("./db/Individuella-recept.db");
                                $query = $db->prepare("SELECT * FROM Kategori");
                                $result = $query->execute();
                                while ($row = $result->fetchArray()) {
                                    echo "<option value='" . $row['KategoriID'] . "'>" . $row['Kategorityp'] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div>
                            <label for="ingredienser">Skriv ingredienserna till receptet:</label><br>
                            <textarea name="ingredienser" id="ingredienser" placeholder="Skriv ingredienser"></textarea>
                        </div>
                        <div>
                            <label for="instruktioner">Skriv instruktionerna för receptet:</label><br>
                            <textarea name="instruktioner" id="instruktioner" placeholder="Skriv instruktionerna"></textarea>
                        </div>
                        <input type="submit" value="Publicera">
                    </form>
                </div>
            </section>
        </main>
        <?php include 'footer.php'; ?>
    </div>
</body>
</html>
