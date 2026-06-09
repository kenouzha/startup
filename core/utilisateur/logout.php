<?php session_start(); ob_start(); 

session_regenerate_id();
$_SESSION = null;
session_destroy();
header('location: ../../index.html');

