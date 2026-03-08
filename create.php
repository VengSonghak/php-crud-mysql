<?php
include "database.php";

if ($_SERVER['REQUEST_METHOD']=="POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "INSERT INTO clients (name,email,phone,address)
            VALUES ('$name','$email','$phone','$address')";

    $connection->query($sql);

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>

<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container my-5">

<h2>New Client</h2>

<form method="POST">

<div class="row mb-3">
<label class="col-sm-3 col-form-label">Name</label>
<div class="col-sm-6">
<input type="text" class="form-control" name="name">
</div>
</div>

<div class="row mb-3">
<label class="col-sm-3 col-form-label">Email</label>
<div class="col-sm-6">
<input type="text" class="form-control" name="email">
</div>
</div>

<div class="row mb-3">
<label class="col-sm-3 col-form-label">Phone</label>
<div class="col-sm-6">
<input type="text" class="form-control" name="phone">
</div>
</div>

<div class="row mb-3">
<label class="col-sm-3 col-form-label">Address</label>
<div class="col-sm-6">
<input type="text" class="form-control" name="address">
</div>
</div>

<div class="row mb-3">
<div class="offset-sm-3 col-sm-3 d-grid">
<button type="submit" class="btn btn-primary">Submit</button>
</div>

<div class="col-sm-3 d-grid">
<a class="btn btn-outline-primary" href="index.php">Cancel</a>
</div>

</div>

</form>

</div>

</body>
</html>