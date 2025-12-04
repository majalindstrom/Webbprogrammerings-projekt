<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <title>Registrering</title> 
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="./css/style.css">
    <script src="inloggreg.js"></script>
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
                    <h2>Registrera dig!</h2>
                    <div id="error-message">
                        <?php
                        if (isset($_GET['error'])) {
                            echo "<script>alert('" . $_GET['error'] . "');</script>";
                        }
                        ?>
                    </div>
                    <form name="registrering" action="registreringshantering.php" method="POST" onsubmit="return testReg()" class="profile-form">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" placeholder="elin123@gmail.com" required>

                        <label for="användarnamn">Användarnamn:</label>
                        <input type="text" id="användarnamn" name="användarnamn" placeholder="elin123" required>

                        <label for="lösenord">Välj lösenord:</label>
                        <input type="password" id="lösenord" name="lösenord" placeholder="minst 7 tecken" required>
                    
                        <input type="submit" value="Registrera mig">
                    </form>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
