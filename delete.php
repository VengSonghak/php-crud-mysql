<?php

include "database.php";

$id = $_GET['id'];

$sql = "DELETE FROM clients WHERE id = $id";

$connection->query($sql);

header("location:index.php");

?>