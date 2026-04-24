<?php
// ================================
// ค่าระบบ
// ================================
$currentYear = 2569;

// เริ่ม session เพื่อเก็บข้อมูลหลายคน
session_start();

if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}

// ================================
// Function: คำนวณอายุ
// ================================
function calculateAge($birthYear, $currentYear) {
    return $currentYear - $birthYear;
}

// ================================
// Function: ตรวจสอบข้อมูล + สิทธิ์
// ================================
function checkAccess($birthYear, $currentYear) {

    if ($birthYear > $currentYear) {
        return "⚠ ข้อมูลปีเกิดไม่ถูกต้อง";
    }

    $age = calculateAge($birthYear, $currentYear);

    if ($age > 120) {
        return "⚠ กรุณาตรวจสอบข้อมูลอีกครั้ง";
    }

    if ($age < 18) {
        return "❌ ไม่อนุญาตให้เข้าใช้งาน";
    }

    return "✅ อนุญาตให้เข้าใช้งาน";
}

// ================================
// ประมวลผล Form
// ================================
if (isset($_POST['username']) && isset($_POST['birthYear'])) {

    $username = trim($_POST['username']);
    $birthYear = (int)$_POST['birthYear'];

    if (!empty($username) && !empty($birthYear)) {

        $age = calculateAge($birthYear, $currentYear);
        $status = checkAccess($birthYear, $currentYear);

        $_SESSION['users'][] = [
            "username" => $username,
            "birthYear" => $birthYear,
            "age" => $age,
            "status" => $status
        ];
    }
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
    <input type="text" name="username" required><br><br>

    ปีเกิด (พ.ศ.):<br>
    <input type="number" name="birthYear" required><br><br>

    <button type="submit">เพิ่มผู้ใช้</button>
</form>

<hr>

<h3>รายชื่อผู้ใช้ทั้งหมด</h3>

<?php
// ================================
// loop แสดงผลข้อมูลผู้ใช้
// ================================
foreach ($_SESSION['users'] as $user) {

    echo "ชื่อ: " . htmlspecialchars($user['username']) . "<br>";
    echo "ปีเกิด: " . $user['birthYear'] . "<br>";
    echo "อายุ: " . $user['age'] . " ปี<br>";
    echo "สถานะ: " . $user['status'] . "<br>";
    echo "<hr>";
}
?>

</body>
</html>