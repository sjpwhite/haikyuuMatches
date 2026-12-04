<?php


require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/get_session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? null;
    if ($action === 'login') {
        $login_user = $_POST['loginUsername'] ?? null;
        $login_pass = $_POST['loginPassword'] ?? null;

        if (is_string($login_user) && is_string($login_pass)) {
            try {
                $userQuery = $pdo->prepare(
                    "SELECT *
                    FROM users
                    WHERE username = :username"
                );

                $userQuery->bindValue(':username', $login_user);

                $userQuery->execute();

                $creds = $userQuery->fetch(PDO::FETCH_ASSOC);

                if ($creds !== false && password_verify($login_pass, $creds['password_hash'])) {
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = (int) $creds['user_id'];

                    header('Location: /userpage.php');
                    exit;
                } else {
                    echo "Login failed!";
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                echo "Something went wrong.";
            }
        } else {
            echo "Login failed";
        }
    } elseif ($action === 'register') {
        $reg_user = $_POST['registerUsername'] ?? null;
        $reg_pass = $_POST['registerPassword'] ?? null;

        if (is_string($reg_user) && is_string($reg_pass)) {
            try {
                if (strlen($reg_user) >= 6 && strlen($reg_user) <= 12 && strlen($reg_pass) >= 10 && strlen($reg_pass) <= 55) {
                    $un_available = $pdo->prepare(
                        "SELECT * 
                        FROM users 
                        WHERE username = :username"
                    );

                    $un_available->bindValue(':username', $reg_user);

                    $un_available->execute();

                    $checkUser = $un_available->fetch();

                    if ($checkUser) {
                        echo "That username is not available";
                    } else {
                        $insertData = $pdo->prepare(
                            "INSERT INTO users
                            (username, password_hash)
                            VALUES
                            (:username, :password_hash)"
                        );

                        $insertData->bindValue(':username', $reg_user);
                        $insertData->bindValue(':password_hash', password_hash($reg_pass, PASSWORD_DEFAULT));

                        $insertData->execute();

                        $insertSuccess = $insertData->rowCount();

                        if ($insertSuccess === 1) {
                            $newId = $pdo->lastInsertId();

                            session_regenerate_id(true);

                            $_SESSION['user_id'] = (int) $newId;

                            header('Location: /userpage.php');
                            exit;
                        } else {
                            echo "Something went wrong";
                        }
                    }
                } else {
                    echo "Username must be between 6 and 12 characters, password must be between 10 & 55 characters.";
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                echo "Something went wrong";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="src/styles/components.css">
        <link rel="stylesheet" href="src/styles/login.css">
        <title>Login / Register</title>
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


                <div id="loginSection">
                    <h1 class='haikyuuFont'>LOGIN</h1>
                    <div>
                        <form method="POST" id="loginForm" action="">
                            <label for="loginUsername">Username:</label>
                            <input autocomplete="username" type="text" name="loginUsername" id="loginUsername" required>
                            <label for="loginPassword">Password:</label>
                            <input autocomplete="current-password" type="password" name="loginPassword" id="loginPassword" required>
                            <button id="loginButton" name="action" value="login" type="submit">Login</button>
                        </form>
                    </div>
                </div>


                <div id="registerSection">
                    <h1 class='haikyuuFont'>REGISTER</h1>
                    <div>
                        <form method="POST" id="registerForm" action="">
                            <label for="registerUsername">Username:</label>
                            <input autocomplete="username" minlength=6 maxlength=12 type="text" name="registerUsername" id="registerUsername" required>
                            <label for="registerPassword">Password:</label>
                            <input autocomplete="new-password" minlength=10 maxlength=55 type="password" name="registerPassword" id="registerPassword" required>
                            <button id="registerButton" name="action" value="register" type="submit">Register</button>
                        </form>
                    </div>
                </div>







            </section>
        </main>
    </body>
    <?php // include_once "includes/footer.php"; ?>
    <script type="module" src="src/scripts/redirectScript.js"></script>
</html>