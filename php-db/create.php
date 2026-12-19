<?php

$db = new PDO("mysql:host=127.0.0.1;dbname=project;port=13306", "fairway", "fairway");

$db->query("INSERT INTO users (name, email, phone, address, password, created) VALUES ('Tom', 'tom@gmail.com', '238492832', 'Some address', 'password', NOW())");

echo $db->lastInsertId();
echo "\n";