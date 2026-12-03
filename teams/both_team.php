<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/styles/components.css">
    <link rel="stylesheet" href="../src/styles/teamlists.css">
    <title>All Teams</title>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <main>
        <?php include '../includes/side-bars.php'; ?>
        <section id="mainContent">
            <h2 id="pageTitle">ALL TEAMS</h2>
            <div id="teamOverview">
                <div id="teamViewer">
                    <div id="teamCourt">
                        <div id="halfCourt">
                            <?php 

                            for($i = 1; $i < 7; $i++) {
                                ?><div class="playerIcon" style="#halfCourt div:nth-child(<?php echo $i; ?>) { grid-template-area: <?php echo $i; ?> }">
                                
                                    <img src="" alt="">
                                
                                
                                
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <div id="teamInfo">
                        <div id="infoBanner">
                            <h2>KOGANE</h2>
                        </div>
                        <div id="logoAndRating">
                            <img src="../src/images/team_images/custom/kogane.png" alt="team logo">
                            <p>99</p>
                        </div>
                        <div id="teamLocation">
                            <p>United Kingdom, London</p>
                        </div>
                        <div id="teamLeague">
                            <p>Roblox Volleyball League</p>
                        </div>
                        <div id="teamPlayers">
                            <p>Fredaricodoomberry12</p>
                            <p>Kourai</p>
                            <p>MinecraftLover262</p>
                            <p>mania_kz</p>
                            <p>Thanhnam12</p>
                            <p>motivcc</p>
                        </div>
                        <div id="teamAuthor">
                            <p>©Irrnok</p>
                        </div>
                    </div>
                </div>
                <div id="teamPicker">
                    <div id="teamList">
                        <div id="pickerTitle">
                            <h1>TEAM PICKER</h1>
                        </div>

                        <div id="outlineOne"></div>
                        <div id="outlineTwo"></div>
                        <div id="outlineThree"></div>

                        <div id="pickerList">
                            <div id="haikyuuTeams"><p>HAIKYU!!</p></div>
                            <div id="presetLeagues">
                                <?php

                                require_once __DIR__ . '/../includes/db.php';

                                $presetLeagueStatement = $pdo->prepare(
                                    "SELECT league
                                    FROM teams 
                                    WHERE author = 'Furudate'
                                    GROUP BY league;");

                                $presetLeagueStatement->execute();

                                $haikyuLeagues = $presetLeagueStatement->fetchAll(PDO::FETCH_ASSOC);
                                

                                $presetTeamStatement = $pdo->prepare(
                                    "SELECT team_id,
                                    league,
                                    team_name,
                                    color,
                                    logo
                                    FROM teams
                                    WHERE author = 'Furudate'
                                    ORDER BY team_id;"
                                );

                                $presetTeamStatement->execute();

                                $presetTeams = $presetTeamStatement->fetchAll(PDO::FETCH_ASSOC);

                                foreach($haikyuLeagues as $hLeague) { ?>
                                    <div class="leagueContainer" id="<?php echo $hLeague['league'];?>Container">
                                        <div class="leagueBanner"><p><?php echo $hLeague['league']; ?></p></div>
                                        <div class="leagueTeams">
                                            <?php foreach ($presetTeams as $presetTeam) { ?>
                                            <?php if ($presetTeam['league'] === $hLeague['league']) {?>
                                                    <div class=""id="<?php echo str_replace(' ', '', strtolower($presetTeam['team_name']));?>">

                                                        <img class='teamIcon' style="border: 5px solid <?php echo $presetTeam['color'];?>;"
                                                        src="../src/images/team_images/preset/<?php echo str_replace(' ', '', strtolower($presetTeam['team_name']));?>.png"
                                                         alt="team Icon">
                                                    </div><?php } }?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                            <div id="customTeams"><p>CUSTOM</p></div>
                            <div id="customLeagues">
                                <?php

                                require_once __DIR__ . '/../includes/db.php';

                                $customLeagueStatement = $pdo->prepare(
                                    "SELECT league
                                    FROM teams 
                                    WHERE author != 'Furudate'
                                    GROUP BY league;");

                                $customLeagueStatement->execute();

                                $customLeagues = $customLeagueStatement->fetchAll(PDO::FETCH_ASSOC);
                                

                                $customTeamStatement = $pdo->prepare(
                                    "SELECT team_id,
                                    league,
                                    team_name,
                                    color,
                                    logo
                                    FROM teams
                                    WHERE author != 'Furudate'
                                    ORDER BY team_id;"
                                );

                                $customTeamStatement->execute();

                                $customTeams = $customTeamStatement->fetchAll(PDO::FETCH_ASSOC);

                                foreach($customLeagues as $cLeague) { ?>
                                    <div class="leagueContainer" id="<?php echo $cLeague['league'];?>Container">
                                        <div class="leagueBanner"><p><?php echo $cLeague['league']; ?></p></div>
                                        <div class="leagueTeams">
                                            <?php foreach ($customTeams as $customTeam) { ?>
                                            <?php if ($customTeam['league'] === $cLeague['league']) {?>
                                                    <div class=""id="<?php echo str_replace(' ', '', strtolower($customTeam['team_name']));?>">

                                                        <img class='teamIcon' style="border: 5px solid <?php echo $customTeam['color'];?>;"
                                                        src="../src/images/team_images/custom/<?php echo str_replace(' ', '', strtolower($customTeam['team_name']));?>.png"
                                                         alt="team Icon">
                                                    </div><?php } }?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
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
</body>
</html>