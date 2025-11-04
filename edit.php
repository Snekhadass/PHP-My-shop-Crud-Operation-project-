<?php
// connect
$conn = mysqli_connect("localhost","myadmin","admin@30","myshop");
if (!$conn) die("DB connection failed: " . mysqli_connect_error());

// validate id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<h3 style='color:red'>Invalid or missing ID in URL.</h3>");
}
$id = (int) $_GET['id'];

// fetch
$sql = "SELECT * FROM clients WHERE id = $id";
$res = mysqli_query($conn, $sql);
if (!$res) die("SQL error: " . mysqli_error($conn));
if (mysqli_num_rows($res) === 0) {
    die("<h3 style='color:red'>Client with ID $id not found.</h3>");
}
$row = mysqli_fetch_assoc($res);

// update handler
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $u = "UPDATE clients SET name='$name', email='$email', phone='$phone', address='$address' WHERE id=$id";
    if (mysqli_query($conn, $u)) {
        header("Location: index.php?msg=updated");
        exit;
    } else {
        echo "Update error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Edit</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h3>Edit Client (ID <?= $row['id'] ?>)</h3>
  <form method="post">
    <div class="mb-3"><label>Name</label>
      <input name="name" class="form-control" required value="<?= htmlspecialchars($row['name']) ?>"></div>
    <div class="mb-3"><label>Email</label>
      <input name="email" type="email" class="form-control" required value="<?= htmlspecialchars($row['email']) ?>"></div>
    <div class="mb-3"><label>Phone</label>
      <input name="phone" class="form-control" required value="<?= htmlspecialchars($row['phone']) ?>"></div>
    <div class="mb-3"><label>Address</label>
      <input name="address" class="form-control" required value="<?= htmlspecialchars($row['address']) ?>"></div>
    <button name="update" class="btn btn-success">Update</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
</body>
</html>
