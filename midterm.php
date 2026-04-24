<?php
$currentYear = 2569;
session_start();

if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}


function calculateAge($birthYear, $currentYear) {
    return $currentYear - $birthYear;
}

function checkAccess($birthYear, $currentYear) {

   
    $age = calculateAge($birthYear, $currentYear);

    if ($age >= 20) {
        return "สามารถเข้าร่วมกิจกรรมได้";
    }

    if ($age < 15) {
        return "❌ ไม่สามารถเข้าร่วมกิจกรรมได้";
    }

     if ($age >= 15 ) {
        return "สามารถเข้าร่วมกิจกรรม workshop programing ได้";
    }

     if ($age >= 18 ) {
        return "สามารถเข้าร่วมกิจกรรมได้";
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
            "activities" => $activities,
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

    กิจกรรม : <br>
     <input type="select" name="$activities" required><br><br>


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
    echo "สถานะ: " . $user['status'] . "<br>";
    echo "<hr>";
}
?>

</body>
</html>