<?php
$password = "223611162";

$hash = password_hash($password, PASSWORD_DEFAULT);

echo "$hash";
?>