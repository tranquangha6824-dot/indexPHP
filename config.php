<?php
// echo là câu lệnh để viết ra màn hình
echo " hello world";
?>
<?php
// có thể chèn html vào câu VD: <br>
echo "<br>hiiii";
?>
<?php
print "<br> cho cac ban";
?>
<?php
// khai báo biến trong php bắt đầu bằng dấu $
$bien1 = "biến só một";
$bien2 = "biến số hai";

echo "<br>".$bien1. "<br>". $bien2;
?>

<?php
/* 
Define ("hằng số", "10", true);
echo hằng số;
*/
?>
<?php
print "<br> hằng số";
?>

<?php
$bien3 = 10;

if($bien3 > 5){
    echo "<br> biến 3 lớn hơn 5";
}
else {
    echo "<br> biến 3 nhỏ hơn hoặc bằng 5";
}
?>
<?php
// thực hành if...elseif...else, câu điều kiện nhiều nhánh
$ten = "";

if ($ten == ""){
    echo "<br> bạn chưa nhập tên";
}
elseif ($ten == "admin"){
    echo "<br> xin chào quản trị viên";
}
elseif ($ten == "user"){
    echo "<br> xin chào người dùng";
}
else {
    echo "<br> xin chào: ";
}
?>

<?php
echo strlen("stren là lệnh độ dài chuỗi");
echo str_word_count("stren là lệnh đếm số từ trong chuỗi");
echo strrev("stren là lệnh đảo ngược chuỗi");
echo strpos("stren là lệnh tìm kiếm chuỗi","tìm kiếm");
echo str_replace("lệnh","hàm","stren là lệnh thay thế chuỗi"); // hàm thay thế chuỗi
?>
<?php
// kiểm tra kí tự trong chuỗi
$a = "admin";
$b = "user";
var_dump($a);
var_dump($b);
?>
<?php
// các kiểu dữ liệu trong php
string
int
float
boolean
array
object
null
Resource    
?>
