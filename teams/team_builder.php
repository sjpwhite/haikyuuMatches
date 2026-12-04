<?php
require_once __DIR__ . '/../includes/get_session.php';
if(!isset($_SESSION['user_id'])) {
    header('Location: /register_or_login.php');
    exit;
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/styles/components.css">
    <link rel="stylesheet" href="../src/styles/teambuilder.css">
    <link rel="stylesheet" href="../src/styles/charlists.css">
    <title>Team Builder</title>
</head>
<body>
    <nav>
        <?php include_once '../includes/header.php';
              include_once '../includes/account_button.php';
        ?>
    </nav>
    <main>
        <?php include_once '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h1>TEAM BUILDER</h1>
            <section id="teamCourt">
                <div id="mainCourt">
                    <div id="spot0" class="playerSector">
                        <img class="playerIcon" src="" alt="">
                    </div>
                    <div id="spot1" class="playerSector">
                        <img class="playerIcon" src="" alt="">
                    </div>
                    <div id="spot2" class="playerSector">
                        <img class="playerIcon" src="" alt="">
                    </div>
                    <div id="spot3" class="playerSector">
                        <img class="playerIcon" src="" alt="">
                    </div>
                    <div id="spot4" class="playerSector">
                        <img class="playerIcon" src="" alt="">
                    </div>
                    <div id="spot5" class="playerSector">
                        <img class="playerIcon" src="" alt="">
                    </div>
                </div>
                <div class="playerSector" id="liberoPosition">
                    <img class="playerIcon" id="liberoIcon" src="" alt="">
                </div>
                <button id="teamSubmit" form="submitTeam" type="submit">CREATE TEAM</button>
            </div>
            </section>
            <form action="/team_builder.php" method="POST" id="submitTeam" hidden>
                <input type="number" name="player1" id="" required>
                <input type="number" name="player2" id="" required>
                <input type="number" name="player3" id="" required>
                <input type="number" name="player4" id="" required>
                <input type="number" name="player5" id="" required>
                <input type="number" name="player6" id="" required>
                <input type="number" name="player7" id="" required>
            </form>
            <section id="characterPicker">
                <div id="charList">
                    <?php

                    require_once __DIR__ . '/../includes/db.php';

                    $stmt = $pdo->prepare(
                        "SELECT image,
                        characters.char_id,
                        team_characters.team_id,
                        teams.color,
                        characters.author_id,
                        characters.position
                        FROM characters 
                        LEFT JOIN team_characters
                        ON characters.char_id = team_characters.char_id
                        LEFT JOIN teams
                        ON team_characters.team_id = teams.team_id
                        WHERE characters.author_id IN (2, :id)
                        ORDER BY characters.char_id");

                    $stmt->bindValue(":id", $_SESSION['user_id']);
                    $stmt->execute();

                    $chars = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach($chars as $char) { ?>
                        <div class="charIcon" id="<?php echo $char['char_id']; ?>" style="border: 5px solid <?php echo $char['color'] ?? '#555555'; ?>">
                            <img src="../src/images/char_images/<?php $charAuthor = ($char['author_id'] === 2) ? 'preset/' : 'custom/'; echo $charAuthor; echo $char['image']; ?>" alt="">
                        </div>
                    <?php } ?>
                </div>
            </section>
        </section>
    </main>
    <?php // include_once '../includes/footer.php'; ?>
</body>

<script type="module" src="../src/scripts/redirectScript.js"></script>
<script src="../src/scripts/teambuilder.js"></script>
</html>