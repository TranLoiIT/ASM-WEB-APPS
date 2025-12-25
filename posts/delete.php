<?php
require "../config/database.php";
require "../includes/auth.php";

$id=$_GET['id'];
$post=$pdo->query("SELECT * FROM posts WHERE id=$id")->fetch();

if($post['user_id']!=user()['id'] && !is_admin()) die("403");

$pdo->query("DELETE FROM posts WHERE id=$id");
header("Location: /blog/index.php");
