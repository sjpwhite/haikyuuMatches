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
    <title>Character Info</title>
</head>
<body>
    <nav>
            <?php include '../includes/header.php'; 
          include '../includes/account_button.php'; ?>
    </nav>
    <main>
        <?php include_once '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h1 id="pageTitle">CHARACTER INFO</h1>
            <section id="infoSection">
                <div id="viewerSection">
                    <h1>CHARACTER VIEWER</h1>
                    <figure>
                        <img src="../src/images/assets/preset-viewer.jpg" alt="Preset character portraits on the left and Hinata Shoyo’s player card on the right" style="display: block; width: 100%; height: auto;">
                        <figcaption style="padding: 12px;">
                            Scroll through the portraits on the left and click one to change the player card.
                            The card on the right shows the player’s age, height, position, and overall rating.
                            Their team and individual skills, like power, speed, and receiving, are listed underneath.
                        </figcaption>
                    </figure>
                </div>
                <div id="builderSection">
                    <h1>CHARACTER BUILDER</h1>
                    <figure>
                        <img src="../src/images/assets/builder-view.jpg" alt="Character Builder with a name and portrait on the left, personal details in the middle, and skill fields on the right" style="display: block; width: 100%; height: auto;">
                        <figcaption style="padding: 12px; color: whitesmoke;">
                            Enter your character’s name above the portrait and click the silhouette to choose an image.
                            Use the Personal column to enter their details and pick a position.
                            The Stats column is where you enter their volleyball skills.
                            The arrow beside Submit switches between the form controls.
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