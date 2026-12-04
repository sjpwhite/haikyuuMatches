<?php

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/get_session.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: /register_or_login.php');
    exit;
}




if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $_SESSION = [];

    if (session_destroy()) {

        setcookie(session_name(), '', [
        'expires' => time() -50,
        'path' => '/'
        ]);

        header('Location: /register_or_login.php');
        exit;

    } else {
        echo "Something went wrong";
        exit;
    }
}


$userNameQuery = $pdo->prepare(
    "SELECT username
    FROM users
    WHERE user_id = :id"
);

$userNameQuery->bindValue(':id', $_SESSION['user_id']);

$userNameQuery->execute();

$username = $userNameQuery->fetch(PDO::FETCH_ASSOC);
if($username) {
    $username = $username['username'];
} else {
    echo "Something went wrong.";
    exit;
}


?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="src/styles/components.css">
        <link rel="stylesheet" href="src/styles/userpage.css">
        <title>User Page</title>
    </head>
    <body>
        <nav>
            <?php include_once "includes/header.php";
                include_once "includes/account_button.php";
            ?>
        </nav>
        <main>
            <?php include_once "includes/side-bars.php"; ?>
            <section id="mainContent">
                <h1>USER PAGE</h1>
                <div id="userDetails">
                    <h3 id="userIdLabel">User ID:</h3>
                    <h3 id="userIdValue"><?php echo $_SESSION['user_id']; ?></h3>
                    

                    <h3 id="userNameLabel">Username: </h3>
                    <h3 id="userNameValue"><?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></h3>
                </div>
                <div id="logoutForm">
                    <form method="POST" id="logUserOut" action="/userpage.php">
                        <button form="logUserOut" id="logoutButton" type="submit">LOGOUT</button>
                    </form>
                </div>
        </section>
    </main>
</body>
    <script type="module" src="src/scripts/redirectScript.js"></script>
</html>