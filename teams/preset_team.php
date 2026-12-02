<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/styles/components.css">
    <link rel="stylesheet" href="../src/styles/teamlists.css">
    <title>Preset Teams</title>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <main>
        <?php include '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h2>PRESET TEAMS</h2>
            <div id="teamOverview">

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
</body>
</html>