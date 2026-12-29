<?php
require_once "config.php";
$result = mysqli_query($conn, "SELECT * FROM contacts");
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>دفترچه تلفن زهرا صفری</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>لیست مخاطبین</h1>
<a href="add.php">+ افزودن مخاطب جدید</a>
<table>
    <tr>
        <th>ID</th>
        <th>نام کامل</th>
        <th>شماره تماس</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['fullname']; ?></td>
        <td><?php echo $row['phone']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
