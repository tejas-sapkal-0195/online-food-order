<?php
require_once __DIR__ . '/config/constants.php';

// Destroy session and redirect
session_unset();
session_destroy();

header('Location: index.php');
exit;
