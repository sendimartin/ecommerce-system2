<?php
session_start();
require_once '../php/functions.php';

if (!isLoggedIn()) {
    redirect('../user/login.php');
}

$id = (int)$_GET['id'];
addToCart($id, 1);

$referer = $_SERVER['HTTP_REFERER'] ?? '../index.php';
redirect($referer);
?>