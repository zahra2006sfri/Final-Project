<?php
$conn = mysqli_connect("localhost", "root", "", "zahra_phonebook");
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>
