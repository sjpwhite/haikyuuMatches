<?php
require_once __DIR__ . '/includes/get_session.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Haikyu!! Matchup</title>
    <link rel="stylesheet" href="src/styles/main.css">
    <link rel="stylesheet" href="src/styles/components.css">
</head>
<body>
    <nav>
        <?php include 'includes/header.php'; ?>
        <?php include 'includes/account_button.php' ?>
    </nav>
    <main>
        <?php include 'includes/side-bars.php'; ?>
        <section id="mainContent">
            <section id="introSection">
                <div>
                    <h2>Welcome to</h2>
                    <h2 class="haikyuuFont">Haikyu!! Matchup</h2>
                    
                </div>
                <div id="introParagraph">
                    <p>Thanks for visiting the site! This is a project I've been working on for quite a while.</p>
                    <p>The main aspect of this site is the match simulator, where you place haikyuu teams against eachother in a battle of volleyball!</p>
                    <p>Use team & characters from the manga itself, or create your own with the custom builder tools!</p>
                    <p>The buttons below will help you find your way.</p>
                    <p>Have fun!</p>
                </div>
            </section>
            <section id="sectorButtons">
                <div data-url='/characters' class="sectorButton" id="characters">
                    <p>CHARACTERS<p>
                    <div class="sectorImage">
                        <img src="src/images/assets/characterbanner.jpg">
                    </div>
                </div>
                <div data-url='/teams' class="sectorButton" id="teams">
                    <p>TEAMS<p>
                    <div class="sectorImage">
                        <img src="src/images/assets/teambanner.jpeg">
                    </div>
                </div>
                <div data-url='/matches' class="sectorButton" id="matches">
                    <p>MATCHUP<p>
                    <div class="sectorImage">
                        <img src="src/images/assets/matchbanner.jpg">
                    </div>
                </div>
            </section>
        </section>
    </main>
    </body>
    <?php include 'includes/footer.php'; ?>
    <script type="module">
    import { switchPage } from '/src/scripts/redirectScript.js';

    document.querySelectorAll('.sectorButton').forEach(button => {
        button.addEventListener('click', switchPage);
    });
    </script>
</html>