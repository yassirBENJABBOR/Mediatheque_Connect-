<?php
if(session_status()=== PHP_SESSION_NONE){
    session_start();
}

function isLoggedIn(){
    return isset($_SESSION['ID_utilisateur']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function logout() {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}
?>