<?php
require_once __DIR__ . '/../includes/get_session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/styles/components.css">
    <link rel="stylesheet" href="../src/styles/charbuilder.css">
    <title>Character Builder</title>
</head>
<body>
    <nav>
            <?php include '../includes/header.php'; 
          include '../includes/account_button.php'; ?>
    </nav>
    <main>
        <?php include '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h2 id='chartitle'>CHARACTER BUILDER</h2>
            <div id="buildContainer">
                <div id='characterCard'>
                    <div id="cardBanner">
                        <h1>IDENTIFICATION CARD</h1>
                    </div>
                    <form action="" id="characterForm" method="POST" enctype="multipart/form-data"></form>
                    <input type="text" name="charName" id="charName" placeholder="Input Name.." form="characterForm" pattern="[A-za-z]{1,24}" required>
                    <p id="personalLabel">PERSONAL</p>
                    <p id="statsLabel">STATS</p>
                    <div id="cardPhoto">
                        <label for="charImage" id="previewHolder">
                            <img src="../src/images/assets/char_image_placerholder.png" alt="character preview" id="imagePreview">
                        </label>
                        <input type="file" name="charImage" id="charImage" accept="image/*" form="characterForm" hidden>
                    </div>
                    <div id="personalInputs">
                        <label for="charGender">Gender</label>
                        <div id="genderWars">
                            <input type="radio" name="charGender" id="male" form="characterForm">
                            <label for="male">Male</label>
                            <input type="radio" name="charGender" id="female" form="characterForm">
                            <label for="female">Female</label>
                            <input type="radio" name="charGender" id="other" form="characterForm">
                            <label for="other">Other</label>
                        </div>
                        <label for="charNation">Nationality</label>
                        <select name="charNation" id="charNation" form="characterForm" required>
                            <option value="japan">Japan</option>
                            <option value="spain">Spain</option>
                            <option value="italy">Italy</option>
                            <option value="france">France</option>
                            <option value="iran">Iran</option>
                            <option value="brazil">Brazil</option>
                            <option value="poland">Poland</option>
                            <option value="belgium">Belgium</option>
                            <option value="netherlands">The Netherlands</option>
                            <option value="germany">Germany</option>
                            <option value="sweden">Sweden</option>
                        </select>
                        <label for="charAge">Age</label>
                        <input type="text" name='charAge' id='charAge' form="characterForm" pattern="\d{1,2}" min=16 max=99 required>
                        <label for="cm">cm</label>
                        <label for="charHeight">Height</label>
                        <input type="text" id='charHeight' form="characterForm" pattern="\d{3}" min=100 max=240 required>
                        <label for="charPosition">Position</label>
                        <select name="charPosition" id="charPosition" form="characterForm" required>
                            <option value="setter">Setter</option>
                            <option value="middle_blocker">Middle Blocker</option>
                            <option value="outside_hitter">Outside Hitter</option>
                            <option value="opposite_hitter">Opposite Hitter</option>
                            <option value="libero">Libero</option>
                        </select>
                    </div>
                    <div id="statsInputs">
                        <label for="power">Power</label>
                        <input type="number" name="power" id="power" form="characterForm" pattern="\d{1,2}" min=1 max=99 required>
                        <label for="speed">Speed</label>
                        <input type="number" name="speed" id="speed" form="characterForm" pattern="\d{1,2}" min=1 max=99 required>
                        <label for="receive">Receiving</label>
                        <input type="number" name="receiving" id="receiving" form="characterForm" pattern="\d{1,2}" min=1 max=99 required>
                        <label for="block">Blocking</label>
                        <input type="number" name="block" id="block" form="characterForm" pattern="\d{1,2}" min=1 max=99 required>
                        <label for="jump">Jump Power</label>
                        <input type="number" name="jump" id="jump" form="characterForm" pattern="\d{1,2}" min=1 max=99 required>
                        <label for="serve">Serving</label>
                        <input type="number" name="serve" id="serve" form="characterForm" pattern="\d{1,2}" min=1 max=99 required>
                        <label for="set">Setting</label>
                        <input type="number" name="set" id="set" form="characterForm" pattern="\d{1,2}" min=1 max=99 required>
                        <label for="technique">Technique</label>
                        <input type="number" name="technique" id="technique" form="characterForm" pattern="\d{1,2}" min=1 max=99 required>
                        <label for="gamesense">Game Sense</label>
                        <input type="number" name="gamesense" id="gamesense" form="characterForm" pattern="\d{1,2}" min=1 max=99required>
                        <label for="stamina">Stamina</label>
                        <input type="number" name="stamina" id="stamina" form="characterForm" pattern="\d{1,2}" min=1 max=99 required>
                    </div>
                    <img class='arrows' id='leftArrow' src="../src/images/assets/realarrow.png" alt="left arrow" hidden>
                    <button type="submit" id="submit" form="characterForm">SUBMIT</button>
                    <button type="reset" id="reset" form="characterForm" hidden>RESET</button>
                    <button type="button" id="random" hidden>RANDOMIZE</button>
                    <img class='arrows' id='rightArrow' src="../src/images/assets/realarrow.png" alt="left arrow">
                </div>
            </div>
        </section>
    </main>
    <?php // include '../includes/footer.php'; ?>

    <script type="module">
    import { switchPage } from '../src/scripts/redirectScript.js';

    document.querySelectorAll('.choiceContainer').forEach(button => {
        button.addEventListener('click', switchPage);
    });
    </script>
    <script src="../src/scripts/charbuilder.js"></script>
</body>
</html>