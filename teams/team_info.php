<?php
require_once __DIR__ . '/../includes/get_session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/styles/components.css">
    <link rel="stylesheet" href="../src/styles/infopage.css">
    <title>Team Info</title>
</head>
<body>
    <nav>
            <?php include '../includes/header.php'; 
          include '../includes/account_button.php'; ?>
    </nav>
    <main>
        <?php include_once '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h1 id="pageTitle">TEAM INFO</h1>
            <section id="infoSection">
                <div id="viewerSection">
                    <h1>TEAM VIEWER</h1>
                    <figure>
                        <img src="../src/images/assets/preset-team-viewer.jpg" alt="Preset Teams with the court on the left, the Karasuno roster card on the right, and the team picker below" style="display: block; width: 100%; height: auto;">
                        <figcaption style="padding: 12px;">
                            Click a team logo in the Team Picker to change the team you’re viewing.
                            The card on the right shows the team’s rating, location, league, and roster.
                            The court on the left shows where the players line up.
                        </figcaption>
                    </figure>
                </div>
                <div id="builderSection">
                    <h1>TEAM BUILDER</h1>
                    <figure>
                        <img src="../src/images/assets/team-builder-view.jpg" alt="Team Builder with six court spots, a separate libero spot below on the left, and the character picker underneath" style="display: block; width: 100%; height: auto;">
                        <figcaption style="padding: 12px; color: whitesmoke;">
                            Sign in to open Team Builder, then choose players from the portraits below the court.
                            The main court has six spots, and the separate spot below it is for the libero.
                        </figcaption>
                    </figure>
                </div>
            </section>
        </section>
    </main>
    <?php // include_once '../includes/footer.php'; ?>
</body>

<script type="module" src="../src/scripts/redirectScript.js"></script>

</html>