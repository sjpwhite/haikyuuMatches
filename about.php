<?php
require_once __DIR__ . '/includes/get_session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="src/styles/components.css">
    <link rel="stylesheet" href="src/styles/infopage.css">
    <title>About</title>
</head>
<body>
    <nav>
        <?php include __DIR__ . '/includes/header.php'; ?>
    </nav>
    <main>
        <?php include __DIR__ . '/includes/side-bars.php'; ?>
        <section id="mainContent">
            <h1 id="pageTitle">ABOUT</h1>
            <section id="infoSection" style="height: auto; grid: auto / 100%;">
                <div style="width: min(90%, 32rem); justify-self: center; background-color: lightslategray; padding: 48px 28px; font-size: 19px; line-height: 1.6;">
                    <p>Haikyu!! MatchUp is a fan-made volleyball project inspired by Haruichi Furudate’s manga. The idea is to browse players, put together teams, and see how they might match up on the court.</p>
                    <p style="margin-top: 36px;"><strong>Characters.</strong> Browse preset and custom players to see their positions, teams, and skill ratings. Character Builder lets you fill out a player card with a portrait, personal details, and volleyball stats.</p>
                    <p style="margin-top: 36px;"><strong>Teams.</strong> Browse teams by league and open their roster cards. In Team Builder, you can pick players for six court spots and a separate libero spot.</p>
                    <p style="margin-top: 36px;"><strong>Matches.</strong> The planned simulator will pit two teams against each other, and Match History will show the results. Both are in development.</p>
                </div>
            </section>
        </section>
    </main>
</body>
</html>
