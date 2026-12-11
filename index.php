<?php
session_start();                      // simpan pesanan sementara
require 'classes/Menu.php';           // panggil class
require 'classes/Pesanan.php';

$menu = new Menu();                   // buat object

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ambil input, validasi, proses
}
?>
<!-- HTML: form input dan tabel output -->