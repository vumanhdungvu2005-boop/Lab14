<?php
session_start();

require_once 'controllers/ProductController.php';

$controller = new ProductController();
$action = $_GET['action'] ?? 'index';
$controller->$action();
