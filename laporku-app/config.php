<?php

$conn = mysqli_connect(
"localhost",
"root",
"",
"laporku"
);

?>
<?php
$conn = mysqli_connect("localhost","root","","laporku");

if(!$conn){
    die("Database connection failed");
}
?>