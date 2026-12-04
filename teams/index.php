<?php
require_once __DIR__ . '/../includes/get_session.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/styles/landing.css">
    <link rel="stylesheet" href="../src/styles/components.css">
    <title>Teams</title>
</head>
<body>
    <nav>
            <?php include '../includes/header.php'; 
          include '../includes/account_button.php'; ?>
    </nav>
    <main>
        <?php include '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h2 class="haikyuuFont">Teams</h2>
            <div data-url='/teams/preset_team.php' class="choiceContainer" id="presetTeam">
                <div class="choiceImage">
                    <img src="../src/images/assets/presetteams.jpg" alt="preset image">
                </div>
                <p>PRESETS</P>
            </div>
            <p data-url='/teams/both_team.php' class='choiceContainer' id="bothSet">OR</p>
            <div data-url='/teams/custom_team.php' class="choiceContainer" id="customTeam">
                <div class="choiceImage">
                    <img src="../src/images/assets/customteam.jpg" alt="custom character image">
                </div>
                <p>CUSTOM</p>
            </div>
            <div data-url='/teams/team_builder.php' class="choiceContainer" id="builderTeam">
                <div class="choiceImage">
                    <img src="../src/images/assets/teambuilder.jpeg" alt="character builder image">
                </div>
                <p>TEAM BUILDER</p>
            </div>
            <div data-url='/teams/team_info.php' class="choiceContainer" id="infoTeam">
                <div class="choiceImage">
                    <img src="../src/images/assets/teaminfo.jpg" alt="character info image">
                </div>
                <p>TEAM INFO</p>
            </div>
        </section>
        </section>
    </main>
    <?php include '../includes/footer.php'; ?>
    <script type="module">
    import { switchPage } from '../src/scripts/redirectScript.js';

    document.querySelectorAll('.choiceContainer').forEach(button => {
        button.addEventListener('click', switchPage);
    });
    </script>
</body>
</html>