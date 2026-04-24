<?php
// ================================
// ค่าระบบ
// ================================
$currentYear = 2569;

// ================================
// เตรียมตัวแปรเก็บข้อมูลผู้ใช้
// ================================
$users = [];

// ================================
// Function: คำนวณอายุ
// ================================
function calculateAge($birthYear, $currentYear) {
    
}

// ================================
// Function: ตรวจสอบสิทธิ์
// ================================
function checkAccess($age, $birthYear, $currentYear) {

}

// ================================
// ประมวลผล Form
// ================================
if (isset($_POST['username']) && isset($_POST['birthYear'])) {


}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Age Gate Web App</title>
</head>
<body>

<h2>ระบบตรวจสอบสิทธิ์เข้าใช้งานเว็บไซต์</h2>

<form method="post">
    ชื่อผู้ใช้:<br>
    <input type="text" name="username"><br><br>

    ปีเกิด (พ.ศ.):<br>
    <input type="number" name="birthYear"><br><br>

    <button type="submit">เพิ่มผู้ใช้</button>
</form>

<hr>

<?php
// ================================
// แสดงผลผู้ใช้ทั้งหมด
// ================================
foreach ($users as $user) {

}
?>

</body>
</html>