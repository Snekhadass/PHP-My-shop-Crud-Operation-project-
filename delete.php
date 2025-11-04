<?php
$conn = mysqli_connect("localhost","myadmin","admin@30","myshop");
if (!$conn) die("DB connection failed: " . mysqli_connect_error());

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<h3 style='color:red'>Invalid or missing ID in URL for delete.</h3>");
}
$id = (int) $_GET['id'];

$sql = "DELETE FROM clients WHERE id = $id";
if (mysqli_query($conn, $sql)) {
    header("Location: index.php?msg=deleted");
    exit;
} else {
    echo "Delete error: " . mysqli_error($conn);
}
?>
