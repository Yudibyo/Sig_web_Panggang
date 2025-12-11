<?php
// Test koneksi database
try {
    $conn = new mysqli('127.0.0.1', 'root', '', 'desa_panggang');
    if ($conn->connect_error) {
        echo "ERROR: " . $conn->connect_error . "\n";
        exit(1);
    } else {
        echo "OK: Koneksi database 'desa_panggang' berhasil!\n";
        $conn->close();
        exit(0);
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}


