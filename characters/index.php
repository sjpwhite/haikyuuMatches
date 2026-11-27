<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="src/styles/landing.css">
    <link rel="stylesheet" href="src/styles/components.css">
    <title>Characters</title>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <main>
        <?php include '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h2 class="haikyuuFont">Characters</h2>
            <div class="choiceContainer" id="presetChar">
                <div class="choiceImage">
                    <img src="../src/images/presetimage.png" alt="preset image">
                </div>
                <p>PRESETS</P>
            </div>
            <p id="bothSet">OR</p>
            <div class="choiceContainer" id="customChar">
                <div class="choiceImage">
                    <img src="../src/images/custom.jpg" alt="custom character image">
                </div>
                <p>CUSTOM</p>
            </div>
            <div class="choiceContainer" id="builderChar">
                <div class="choiceImage">
                    <img src="../src/images/charbuilder.jpg" alt="character builder image">
                </div>
                <p>CHARACTER</br>BUILDER</p>
            </div>
            <div class="choiceContainer" id="infoChar">
                <div class="choiceImage">
                    <img src="../src/images/charinfo.jpg" alt="character info image">
                </div>
                <p>CHARACTER</p>
                <p>INFO</p>
            </div>
        </section>
    </main>
    <?php include '../includes/footer.php'; ?>

    <script src='redirectScript.js'></script>
</body>
</html>