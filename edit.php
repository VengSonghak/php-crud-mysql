<?php

include "database.php";

$id = $_GET['id'];

$sql = "SELECT * FROM clients WHERE id=$id";
$result = $connection->query($sql);
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "UPDATE clients 
            SET name='$name',
                email='$email',
                phone='$phone',
                address='$address'
            WHERE id=$id";

    $connection->query($sql);

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Client</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container my-5">

<h2>Edit Client</h2>

<form method="POST">

<div class="row mb-3">
<label class="col-sm-3 col-form-label">Name</label>
<div class="col-sm-6">
<input type="text" class="form-control" name="name" value="<?php echo $row['name']; ?>">
</div>
</div>

<div class="row mb-3">
<label class="col-sm-3 col-form-label">Email</label>
<div class="col-sm-6">
<input type="text" class="form-control" name="email" value="<?php echo $row['email']; ?>">
</div>
</div>

<div class="row mb-3">
<label class="col-sm-3 col-form-label">Phone</label>
<div class="col-sm-6">
<input type="text" class="form-control" name="phone" value="<?php echo $row['phone']; ?>">
</div>
</div>

<div class="row mb-3">
<label class="col-sm-3 col-form-label">Address</label>
<div class="col-sm-6">
<input type="text" class="form-control" name="address" value="<?php echo $row['address']; ?>">
</div>
</div>

<div class="row mb-3">

<div class="offset-sm-3 col-sm-3 d-grid">
<button type="submit" class="btn btn-primary">Update</button>
</div>

<div class="col-sm-3 d-grid">
<a class="btn btn-outline-primary" href="index.php">Cancel</a>
</div>

</div>

</form>

</div>

</body>
</html>