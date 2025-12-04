<?php 
include 'header.php'; 

if (isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
} 
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <title> Inloggning </title> 
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="./css/style.css">
    <script src="inloggreg.js"></script>
</head>

<body>
    <div class="container">
        <main>
            <section class="hero">
                <div class="profile-details">
                    <h2>Logga in</h2>
                    <form name="inloggning" action="inloggningshantering.php" method="post" onsubmit="return testInlogg()" class="profile-form">
                        <label for="användarnamn">Användarnamn:</label>
                        <input type="text" id="användarnamn" name="användarnamn" placeholder="elin123" required>

                        <label for="lösenord">Lösenord:</label>
                        <input type="password" id="lösenord" name="lösenord" placeholder="minst 8 tecken" required>

                        <input type="submit" value="Logga in">

                        <p id="noAcc">Har du inte ett konto? <a href="registrering.php">Registrera dig!</a></p>
                    </form>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
