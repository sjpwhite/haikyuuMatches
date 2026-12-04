<?php

session_set_cookie_params([
    "lifetime" => 0,
    'path' => '/',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax'
]);

ini_set('session.use_strict_mode', '1');

session_start();

?>