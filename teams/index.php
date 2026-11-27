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
    <?php include '../includes/header.php'; ?>
    <main>
        <?php include '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h2 class="haikyuuFont">Teams</h2>
            <div class="choiceContainer" id="presetTeam">
                <div class="choiceImage">
                    <img src="../src/images/presetteams.jpg" alt="preset image">
                </div>
                <p>PRESETS</P>
            </div>
            <p id="bothSet">OR</p>
            <div class="choiceContainer" id="customTeam">
                <div class="choiceImage">
                    <img src="../src/images/customteam.jpg" alt="custom character image">
                </div>
                <p>CUSTOM</p>
            </div>
            <div class="choiceContainer" id="builderTeam">
                <div class="choiceImage">
                    <img src="../src/images/teambuilder.jpeg" alt="character builder image">
                </div>
                <p>TEAM BUILDER</p>
            </div>
            <div class="choiceContainer" id="infoTeam">
                <div class="choiceImage">
                    <img src="../src/images/teaminfo.jpg" alt="character info image">
                </div>
                <p>TEAM INFO</p>
            </div>
        </section>
        </section>
    </main>
    <?php include '../includes/footer.php'; ?>
    <script src="redirectScript.js"></script>
</body>
</html>