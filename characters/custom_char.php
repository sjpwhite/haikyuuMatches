<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/styles/components.css">
    <title>Custom Characters</title>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <main>
        <?php include '../includes/side-bars.php'; ?>
        <section id="mainContent">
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