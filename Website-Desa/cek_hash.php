<?php
$hash = '$2y$10$m7S9Nslwq4PCRnoZhwyRNuRTH0dP/4ttw8uCYSjvJy0U1Pqz0VZzK';

// coba beberapa password
$testPasswords = ['admin99', '123456', 'admin1234', 'supersecret'];

foreach ($testPasswords as $pw) {
    if (password_verify($pw, $hash)) {
        echo "Password cocok: $pw\n";
    } else {
        echo "Tidak cocok: $pw\n";
    }
}
