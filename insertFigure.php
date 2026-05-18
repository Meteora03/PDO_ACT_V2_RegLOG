<?php

session_start();

include "db.php";

$added_by = $_SESSION['user'];

$sql=$conn->prepare(

"INSERT INTO actionfigures

(seller_id,
figure_name,
anime_series,
price,
quantity,
added_by)

VALUES(?,?,?,?,?,?)"

);

$sql->execute([

$_POST['seller_id'],
$_POST['figure_name'],
$_POST['anime_series'],
$_POST['price'],
$_POST['quantity'],
$added_by

]);

header("Location:index.php");

?>