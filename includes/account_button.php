<?php

if (isset($_SESSION['user_id'])) {
    $redirect = '/userpage.php';
    $buttonName = "User Page";
} else {
    $redirect = '/register_or_login.php';
    $buttonName = "Register/Login";
}


?>

<div id="navigation">
    <div id="menuButton">
        <img src="/src/images/assets/realarrow.png" alt="">
    </div>
    <div id="menuList" hidden>
        <p data-url="<?= $redirect; ?>" id="accountButton"><?= $buttonName; ?></p>
    </div>
</div>