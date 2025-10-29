<?php
require 'db.php';
$hash = password_hash('1234', PASSWORD_DEFAULT);
$pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)")
    ->execute(['admin', $hash]);
echo "✅ Utilisateur admin créé !";
