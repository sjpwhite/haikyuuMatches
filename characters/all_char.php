<?php ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/styles/components.css">
    <link rel="stylesheet" href="../src/styles/charlists.css">
    <title>Custom Characters</title>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <main>
        <?php include '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h2>ALL CHARACTERS</h2>
            <div id="charOverview">
                <div id="charList">
                    <?php

                    require_once __DIR__ . '/../includes/db.php';

                    $stmt = $pdo->prepare(
                        "SELECT image,
                        characters.char_id,
                        team_characters.team_id,
                        teams.color,
                        characters.author
                        FROM characters 
                        JOIN team_characters
                        ON characters.char_id = team_characters.char_id
                        JOIN teams
                        ON team_characters.team_id = teams.team_id
                        ORDER BY characters.char_id");
                    $stmt->execute();

                    $chars = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach($chars as $char) { ?>
                        <div class="charIcon" id="char<?php echo $char['char_id']; ?>" style="border: 5px solid <?php echo $char['color']; ?>" class="team<?php echo $char['team_id']; ?>">
                            <img src="../src/images/char_images/<?php if($char['author'] === 'Furudate') {
                                echo 'preset/' . $char['image'];
                            } else {
                                echo 'custom/' . $char['image'];
                            } ?>">
                        </div>
                    <?php } ?>
                </div>

                <div id="chardViewer">
                    <div id="chardContent">
                        <img id="chardNation" src="" alt="">


                        <div id="chardBanner">
                            <h1>Hinata Shoyo</h1>
                        </div>

                        <div id="chardTop">
                            <div>
                                <p>16 YRS</p>
                                <p>90</p>

                                <img src="../src/images/char_images/preset/hinataHS.png" alt="">

                                <p>173cm</p>
                                <p>MIDDLE BLOCKER</p>
                            </div>
                        </div>

                        <div id="chardTeam">
                            <h3>Karasuno</h3>
                        </div>

                        <div id="chardBottom">
                            <div>
                                <p>PWR: 99</p>
                                <p>SPE: 99</p>
                                <p>JUM: 99</p>
                                <p>REC: 99</p>
                                <p>BLO: 99</p>
                                <p>SET: 99</p>
                                <p>TEC: 99</p>
                                <p>GAM: 99</p>
                                <p>SER: 99</p>
                            </div>
                        </div>

                        <div id="chardAuthor">
                            <h4>Furudate</h4>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include '../includes/footer.php'; ?>

    <script type="module">
    import { switchPage } from '../src/scripts/redirectScript.js';

    document.querySelectorAll('.charIcon').forEach(button => {
        button.addEventListener('click', selectChar);
    });
    </script>
</body>
</html>