<?php

require_once __DIR__ . '/db.php';

$teamID = $_GET['team_id'];

$stmt = $pdo->prepare(
    "SELECT teams.*,
    team_characters.char_id,
    characters.image,
    team_characters.captain,
    characters.position,
    characters.name
    FROM teams
    JOIN team_characters
    ON teams.team_id = team_characters.team_id
    JOIN characters
    ON team_characters.char_id = characters.char_id
    WHERE teams.team_id = :id"
);

$stmt->bindValue(':id', $teamID);

$stmt->execute();

$team = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-type: application/json');

echo json_encode($team);
?>