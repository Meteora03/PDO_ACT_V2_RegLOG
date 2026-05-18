<?php

session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

include "db.php";

$stmt = $conn->query(

"SELECT actionfigures.*,
toyseller.seller_name

FROM actionfigures

INNER JOIN toyseller

ON actionfigures.seller_id =
toyseller.seller_id"

);

?>

<!DOCTYPE html>

<html>

<head>

<link rel="stylesheet"
href="style.css">

<title>Toy Community</title>

</head>

<body>

<h1>Anime Action Figure System</h1>

<p>
Welcome,
<strong><?= $_SESSION['user']; ?></strong>
</p>

<a href="addSeller.php">
Add Seller
</a>

<a href="addFigure.php">
Add Figure
</a>

<a href="logout.php">
Logout
</a>

<br><br>

<table>

<tr>

<th>ID</th>
<th>Seller</th>
<th>Figure</th>
<th>Anime</th>
<th>Price</th>
<th>Quantity</th>
<th>Added By</th>
<th>Last Updated</th>
<th>Action</th>

</tr>

<?php
while($row = $stmt->fetch())
{
?>

<tr>

<td><?= $row['figure_id'] ?></td>

<td><?= $row['seller_name'] ?></td>

<td><?= $row['figure_name'] ?></td>

<td><?= $row['anime_series'] ?></td>

<td><?= $row['price'] ?></td>

<td><?= $row['quantity'] ?></td>

<td><?= $row['added_by'] ?></td>

<td><?= $row['last_updated'] ?></td>

<td>

<a href=
"updateFigure.php?id=<?= $row['figure_id'] ?>">

Update

</a>

<a href=
"deleteFigure.php?id=<?= $row['figure_id'] ?>">

Delete

</a>

</td>

</tr>

<?php
}
?>

</table>

</body>

</html>