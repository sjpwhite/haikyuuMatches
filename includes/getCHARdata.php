<?php

require_once __DIR__ . '/db.php';

$charID = $_GET['char_id'];

$stmt = $pdo->prepare(
    "SELECT characters.*,
    teams.team_name,
    teams.color
    FROM characters
    JOIN team_characters
    ON characters.char_id = team_characters.char_id
    JOIN teams
    ON team_characters.team_id = teams.team_id
    WHERE characters.char_id = :id"
);

$stmt->bindValue(':id', $charID);

$stmt->execute();

$char = $stmt->fetch(PDO::FETCH_ASSOC);

header('Content-type: application/json');

echo json_encode($char);
?>