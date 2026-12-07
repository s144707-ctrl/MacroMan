<?php
// shared connection used by every PHP page

$conn = mysqli_connect("localhost", "root", "", "macroman_db");

if (!$conn)
    die("Connection failed: " . mysqli_connect_error());

?>
