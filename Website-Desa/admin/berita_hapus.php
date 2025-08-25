<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();
$id=(int)($_GET['id']??0);
$conn->query("DELETE FROM berita WHERE id=$id");
header('Location: berita.php');
exit;
?>