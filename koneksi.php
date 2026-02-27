<?php
session_start();
$host = 'localhost';
$user = 'root'; // default for xampp
$pass = ''; // default for xampp
$db = 'db_gadget_zamri';

// First connect to MySQL without specifying a database
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Check if database exists by trying to select it
if (!$conn->select_db($db)) {
    die("<div style='font-family: Arial; padding: 20px; border: 1px solid #f5c6cb; background: #f8d7da; color: #721c24; border-radius: 5px; max-width: 600px; margin: 50px auto;'>
        <h3 style='margin-top:0;'>Database Belum Dibuat!</h3>
        <p>Sistem mendeteksi bahwa database <strong>$db</strong> belum ada di MySQL Anda.</p>
        <p><strong>Cara Memperbaiki:</strong></p>
        <ol>
            <li>Buka <a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a></li>
            <li>Buat database baru dengan nama: <strong>$db</strong></li>
            <li>Pilih menu <strong>Import</strong>, lalu unggah file <strong>db_gadget_zamri.sql</strong> yang ada di folder project ini.</li>
            <li>Setelah berhasil diimport, refresh halaman ini.</li>
        </ol>
        </div>
        <!-- Stop script execution -->");
}
?>
