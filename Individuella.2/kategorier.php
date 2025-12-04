<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <title>Kategorier</title>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="./css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <header>
        <?php
        $nuvarandeKategoriID = isset($_GET['kategoriID']) ? intval($_GET['kategoriID']) : null;
        ?>
        <nav class="header-nav">
            <button class="<?php echo is_null($nuvarandeKategoriID) ? 'active' : ''; ?>"><a href="allaRecept.php">Alla recept</a></button>
            <button class="<?php echo $nuvarandeKategoriID === 1 ? 'active' : ''; ?>"><a href="kategorier.php?kategoriID=1">Frukost</a></button>
            <button class="<?php echo $nuvarandeKategoriID === 2 ? 'active' : ''; ?>"><a href="kategorier.php?kategoriID=2">Lunch</a></button>
            <button class="<?php echo $nuvarandeKategoriID === 3 ? 'active' : ''; ?>"><a href="kategorier.php?kategoriID=3">Middag</a></button>
            <button class="<?php echo $nuvarandeKategoriID === 4 ? 'active' : ''; ?>"><a href="kategorier.php?kategoriID=4">Efterrätt</a></button>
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
                <div class="timeline" id="receptbox"></div>
                <nav>
                    <button onclick="goBack()">Tillbaka</button>

                    <script>
                        function goBack() {
                            window.history.back();
                        }
                    </script>
                </nav>
            </section>
        </main>
    </div>

    <script>
        $(document).ready(function() {
            function laddaKategoriRecept() {
                var kategoriID = <?php echo isset($_GET['kategoriID']) ? intval($_GET['kategoriID']) : 'null'; ?>;
                var url = 'hämtaKategorirecept.php';
                if (kategoriID !== null) {
                    url += '?kategoriID=' + kategoriID;
                }

                $.ajax({
                    url: url,
                    method: 'GET',
                    success: function(response) {
                        $('#receptbox').html(response);
                        $('.recipe-card').on('click', function() {
                            window.location.href = $(this).data('url');
                        });
                    },
                    error: function() {
                        $('#receptbox').html('<p>Det gick inte att hämta kategorirecept.</p>');
                    }
                });
            }
            laddaKategoriRecept();
            setInterval(laddaKategoriRecept, 5000);
        });
    </script>
</body>
</html>
