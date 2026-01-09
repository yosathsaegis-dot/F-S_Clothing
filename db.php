<?php
$conn = mysqli_connect("localhost", "root", "", "fs_clothing");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>