<?php
require_once "config.php";

if (isset($_POST['save'])) {
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];

    $query = "INSERT INTO contacts (fullname, phone) VALUES ('$fullname', '$phone')";
    mysqli_query($conn, $query);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>افزودن مخاطب</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>افزودن مخاطب جدید</h1>
<form method="POST">
    <input type="text" name="fullname" placeholder="نام و نام خانوادگی" required>
    <input type="text" name="phone" placeholder="شماره تماس" required>
    <button type="submit" name="save">ذخیره</button>
</form>
</body>
</html>
