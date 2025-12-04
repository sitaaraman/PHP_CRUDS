<?php
require 'config.php';
require 'auth.php';

$id = $_GET['id'];
$conn->query("DELETE FROM user WHERE id=$id");
header("Location: index.php");
exit;
?>
