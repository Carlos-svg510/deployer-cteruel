<?php
session_start();

define('BASE_PATH', __DIR__);
date_default_timezone_set('Europe/Madrid');

require_once BASE_PATH . '/vendor/autoload.php';

require_once BASE_PATH . '/regles.php';
?>