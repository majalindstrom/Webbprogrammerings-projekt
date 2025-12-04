<?php 
include 'header.php'; 

if (!isset($_SESSION['email'])) {
    header("Location: inloggning.php");
    exit;
} 
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <title>Recept</title>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="./css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            var receptID = <?php echo $_GET['receptID']; ?>;

            function laddaKommentarer() {
                $.ajax({
                    url: 'hämtaKommentarer.php',
                    type: 'GET',
                    data: { receptID: receptID },
                    dataType: 'json',
                    success: function(data) {
                        var commentsHtml = '';
                        $.each(data, function(index, comment) {
                            commentsHtml += '<div class="kommentar"><h4>' + comment.användarnamn + '</h4><p>' + comment.kommentar + '</p></div>';
                        });
                        $('#comments').html(commentsHtml);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error: ' + error);
                        console.error('Response: ' + xhr.responseText);
                        alert('Kunde inte ladda kommentarer.');
                    }
                });
            }

            laddaKommentarer();

            $('#commentForm').submit(function(event) {
                event.preventDefault();

                var kommentar = $('#kommentar').val().trim();
                var receptID = <?php echo $_GET['receptID']; ?>;

                if (kommentar === '') {
                    alert('Kommentaren får inte vara tom');
                    return;
                }

                $.ajax({
                    url: 'dbK.php',
                    type: 'POST',
                    data: {
                        kommentar: kommentar,
                        receptID: receptID
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#kommentar').val('');
                            laddaKommentarer();
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error: ' + error);
                        console.error('Response: ' + xhr.responseText);
                        alert('Kunde inte skicka kommentaren.');
                    }
                });
            });

        });
    </script>
</head>

<body>
    <header>
        <button onclick="goBack()">Tillbaka</button>
        <script>
            function goBack() {
                window.history.back();
            }
        </script>
    </header>
    <div class="container recept-container">
        <main>
            <section class="hero">
                <div class="page-info">
                    <?php
                    if (isset($_GET['receptID'])) {
                        $receptID = $_GET['receptID'];
                        $db = new SQLite3("./db/Individuella-recept.db");
                        $stmt = $db->prepare("SELECT * FROM Recept WHERE receptID = :receptID");
                        $stmt->bindValue(':receptID', $receptID, SQLITE3_INTEGER);
                        $receptResult = $stmt->execute();

                        while ($row = $receptResult->fetchArray()) {
                            echo '<h1>' . htmlspecialchars($row['rubrik']) . '</h1>';

                            $imageData = $row['bild'];
                            $imageBase64 = base64_encode($imageData);
                            $imageSrc = 'data:image/jpeg;base64,' . $imageBase64;
                            echo '<img src="' . $imageSrc . '" alt="' . htmlspecialchars($row['rubrik']) . '" class="recept-bild">';

                            if ($row['ingredienser'] !== null) {
                                echo '<div class="recept-detaljer"><h2>Ingredienser</h2><p>' . nl2br(htmlspecialchars($row['ingredienser'])) . '</p></div>';
                            } else {
                                echo '<div class="recept-detaljer"><p>Ingredienser saknas för detta recept.</p></div>';
                            }
                            if ($row['instruktioner'] !== null) {
                                echo '<div class="recept-detaljer"><h2>Instruktioner</h2><p>' . nl2br(htmlspecialchars($row['instruktioner'])) . '</p></div>';
                            } else {
                                echo '<div class="recept-detaljer"><p>Instruktioner saknas för detta recept.</p></div>';
                            }
                        }
                        $db->close();
                    } else {
                        echo "ReceptID saknas i URL.";
                    }

                    if (isset($_SESSION['användarnamn'])) {
                        $receptID = $_GET['receptID'];
                        $db = new SQLite3("./db/Individuella-recept.db");
                        $stmt = $db->prepare("SELECT COUNT(*) FROM GilladeRecept WHERE ReceptID = :receptID AND AnvändarID = :användarID");
                        $stmt->bindValue(':receptID', $receptID, SQLITE3_INTEGER);
                        $stmt->bindValue(':användarID', $_SESSION['AnvändarID'], SQLITE3_INTEGER);
                        $result = $stmt->execute();
                        $row = $result->fetchArray();

                        $gillat = $row[0] > 0;

                        echo "<div class='gilla'>
                                <form action='" . ($gillat ? "ogilla.php" : "gilla.php") . "' method='POST'>
                                    <input type='hidden' name='ReceptID' value='$receptID'>
                                    <button type='submit' class='gilla-button " . ($gillat ? "gillad" : "") . "'>" . ($gillat ? "Ogilla" : "Gilla") . "</button>
                                </form>
                              </div>";
                    }

                    if (isset($_SESSION['användarnamn'])) {
                        echo "<div class='kommentar'>
                                <form id='commentForm'>
                                    <label for='kommentar'>Kommentera:</label>
                                    <textarea id='kommentar' name='kommentar' placeholder='kommentar'></textarea>
                                    <input type='submit' value='Kommentera'>
                                    <input type='hidden' name='receptID' value='$receptID'>
                                </form> 
                              </div>";
                    }
                    ?>
                    <div id="comments">
                    </div>
                </div>
            </section>
        </main>
        <?php include 'footer.php'; ?>
    </div>
</body>
</html>
