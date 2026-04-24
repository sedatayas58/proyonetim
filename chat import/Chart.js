<?php
session_start();

/*
|---------------------------------------------------
| TÜM SESSION'LARI TEMİZLE
|---------------------------------------------------
*/
$_SESSION = [];

/*
|---------------------------------------------------
| SESSION COOKIE SİL
|---------------------------------------------------
*/
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

/*
|---------------------------------------------------
| SESSION DESTROY
|---------------------------------------------------
*/
session_destroy();

/*
|---------------------------------------------------
| LOGIN SAYFASINA YÖNLENDİR
|---------------------------------------------------
*/
header("Location: login.php");
exit;
?>