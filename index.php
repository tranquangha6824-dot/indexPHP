
<!Doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My PHP Page</title>
    </head>
<body>
    <?php
    // câu lệnh in ra
    echo "<h1> Xin chào đến với PHP </h1>";
    echo "<br> cách học PHP đơn giản nhất";
    echo "<br> các biến và hằng trong PHP";
    print "<br> học PHP cơ bản đến nâng cao";
    print " Done !";
    ?>
    <?php
    // khai báo biến và hằng
    $name = "Nguyễn văn A";
    $age = 18;
    $shcool = " VTC Academy Plush";
    $phone = "0123456789";
    echo "<br> Tên :". $name;
    echo "<br> Tuổi :". $age;
    echo "<br> Trường học :". $shcool;
    print "<br> Số điện thoại :". $phone;
    ?>
    <?php
    $color = "red";
    // định dạng in hoa và in thường
    echo "<br> My car is ". $color;
    // biến color viết thường, nếu viết sai sẽ báo lỗi undefined variable
    echo "<br> My car is ". $COLOR;
    echo "<br> My car is ". $coLOR;
    ?>
    <?php
$t = date("H"); // Lấy giờ hiện tại theo định dạng 24 giờ (00 đến 23)

echo "<p>The hour (of the server) is " . $t;
echo ", and will give the following message:</p>";
// câu điều kiện if, else, elseif
if ($t < "10") {
    echo "Have a good morning!";
} elseif ($t < "20") {
    echo "Have a good day!";
} else {
    echo "Have a good night!";
}
?>
<?php
// vòng lặp for
$colors = array("red", "green", "blue", "yellow");

foreach ($colors as $value) {
  echo "$value <br>";
}
?>
</body>
</html>