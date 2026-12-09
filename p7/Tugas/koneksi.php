<?php
$host = '127.0.0.1';
$user = 'root';
$password = '';
$dbname = 'akademik';
$port = 3306;

$koneksi = new mysqli($host, $user, $password, $dbname, $port);
if ($koneksi->connect_error) {
    die('Koneksi database gagal.');
}
$koneksi->set_charset('utf8mb4');
