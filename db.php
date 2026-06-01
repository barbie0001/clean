<?php
$host = 'localhost';      
$dbname = 'cleaning3';     
$user = 'root';         
$pass = '';               

$db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
session_start();
?>