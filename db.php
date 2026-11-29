<?php

$host = 'localhost';
$dbname = 'haikyu';
$username = 'artificial';
$password = 'W0MpWoMp';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "DB Connection Successful";

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$team1 = $pdo->prepare("SELECT * FROM teams WHERE team_id = :id");

$team1->execute();


$team2->fetch();

print_r($team2);

?>