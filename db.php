<?php
session_start();
$db = new mysqli('127.0.0.1', 'root', '', 'db_movie'); 
if ($db->connect_error) die('Koneksi DB gagal: ' . $db->connect_error);
$db->set_charset('utf8mb4');