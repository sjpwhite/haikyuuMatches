<?php
require_once __DIR__ . '/../includes/get_session.php';
?>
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
    <?php include '../includes/header.php'; 
          include '../includes/account_button.php'; ?>
    <main>
        <?php include '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h2 class="haikyuuFont">Characters</h2>
            <div data-url='/characters/preset_char.php' class="choiceContainer" id="presetChar">
                <div class="choiceImage">
                    <img src="../src/images/assets/presetimage.png" alt="preset image">
                </div>
                <p>PRESETS</P>
            </div>
            <p data-url="/characters/all_char.php" class="choiceContainer" id="bothSet">OR</p>
            <div data-url='/characters/custom_char.php'class="choiceContainer" id="customChar">
                <div class="choiceImage">
                    <img src="../src/images/assets/custom.jpg" alt="custom character image">
                </div>
                <p>CUSTOM</p>
            </div>
            <div data-url='/characters/char_builder.php' class="choiceContainer" id="builderChar">
                <div class="choiceImage">
                    <img src="../src/images/assets/charbuilder.jpg" alt="character builder image">
                </div>
                <p>CHARACTER</br>BUILDER</p>
            </div>
            <div data-url='/characters/char_info.php' class="choiceContainer" id="infoChar">
                <div class="choiceImage">
                    <img src="../src/images/assets/charinfo.jpg" alt="character info image">
                </div>
                <p>CHARACTER</p>
                <p>INFO</p>
            </div>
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