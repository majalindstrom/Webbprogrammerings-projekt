<?php 
include 'header.php'; 
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <title>startsida</title> 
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
                <h2>Populära recept</h2>
                <div class="timeline" id="populäraRecept"></div>
            </section>
        </main>
        <?php include 'footer.php'; ?>
    </div>

    <script>
    $(document).ready(function() {
        function laddaPopuläraRecept() {
            $.ajax({
                url: 'hämtaPopuläraRecept.php',
                method: 'GET',
                success: function(response) {
                    $('#populäraRecept').html(response);
                    $('.recipe-card').on('click', function() {
                        window.location.href = $(this).data('url');
                    });
                },
                error: function() {
                    $('#populäraRecept').html('<p>Det gick inte att hämta de populära recepten.</p>');
                }
            });
        }
        laddaPopuläraRecept();
        setInterval(laddaPopuläraRecept, 5000);
    });
    </script>
</body>
</html>
