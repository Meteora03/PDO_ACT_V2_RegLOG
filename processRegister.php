<?php

include "db.php";

$password = password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);

$sql = $conn->prepare(

"INSERT INTO users
(first_name,last_name,username,password)

VALUES(?,?,?,?)"

);

$sql->execute([

$_POST['first_name'],
$_POST['last_name'],
$_POST['username'],
$password

]);

header("Location: login.php");

?>