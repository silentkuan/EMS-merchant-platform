<?php
// Adds an administrator for a shop. Command line only: php create_employee.php <shop> <username>   (the password is asked for)
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/connection.inc.php';
[$shop, $name] = [$argv[1] ?? '', $argv[2] ?? ''];
if ($shop === '' || $name === '') exit("Usage: php create_employee.php <shop> <username>\n");
$find = $con->prepare('SELECT merchant_id FROM merchant WHERE merchant_name = ?');
$find->bind_param('s', $shop);
$find->execute();
$row = $find->get_result()->fetch_assoc();
if (!$row) exit("No such shop.\n");
echo 'Password (at least 10 characters): ';
$password = rtrim((string) fgets(STDIN), "\r\n");
if (strlen($password) < 10) exit("Too short.\n");
$hash = password_hash($password, PASSWORD_DEFAULT);
$add = $con->prepare("INSERT INTO employee (username, password, role_id, email, mobile, status, merchant_id) VALUES (?, ?, '1', '', '', 1, ?)");
$add->bind_param('ssi', $name, $hash, $row['merchant_id']);
echo $add->execute() ? "Added.\n" : "Could not add the employee.\n";
