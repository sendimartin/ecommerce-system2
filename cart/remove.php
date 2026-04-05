<?php
session_start();
require_once '../php/functions.php';

$id = (int)$_GET['id'];
if (isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
}

redirect('index.php');
?>