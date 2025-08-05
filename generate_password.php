<?php
/**
 * Helper script untuk generate password hash Laravel
 * Simpan file ini di root project Laravel dan jalankan via command line
 * 
 * Usage: php generate_password.php
 */

// Path ke Laravel bootstrap
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

use Illuminate\Support\Facades\Hash;

echo "===========================================\n";
echo "Laravel Password Hash Generator\n";
echo "Untuk Kedai Paparipi Admin System\n";
echo "===========================================\n\n";

// Fungsi untuk generate hash
function generateHash($password) {
    return Hash::make($password);
}

// Password default untuk testing
$passwords = [
    'admin123',
    'password',
    'secret123',
    'paparipi2024',
    'kedai123'
];

echo "Password Hash untuk database:\n";
echo "-----------------------------\n";

foreach ($passwords as $password) {
    $hash = generateHash($password);
    echo "Password: {$password}\n";
    echo "Hash: {$hash}\n\n";
}

// Interactive mode
echo "===========================================\n";
echo "Generate custom password hash:\n";
echo "Masukkan password (kosongkan untuk keluar): ";

$handle = fopen("php://stdin", "r");
$customPassword = trim(fgets($handle));

while (!empty($customPassword)) {
    $customHash = generateHash($customPassword);
    echo "Password: {$customPassword}\n";
    echo "Hash: {$customHash}\n\n";
    
    echo "SQL Insert Statement:\n";
    echo "INSERT INTO nimadkp (username, email, password) VALUES ('your_username', 'your_email@domain.com', '{$customHash}');\n\n";
    
    echo "Masukkan password lain (kosongkan untuk keluar): ";
    $customPassword = trim(fgets($handle));
}

fclose($handle);
echo "Selesai!\n";