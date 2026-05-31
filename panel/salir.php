<?php
require '../admin/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
session_destroy();
header('Location: ' . RUTA . '/acceder.php'); exit;
