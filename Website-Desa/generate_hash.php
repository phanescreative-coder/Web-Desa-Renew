<?php
// Generate password hashes for users

$users = [
    "kpfanindi" => "raramabebyefanindi25",
    "artera" => "kioscantik01"
];

foreach ($users as $username => $password) {
    echo $username . ": " . password_hash($password, PASSWORD_DEFAULT) . "\n";
}
