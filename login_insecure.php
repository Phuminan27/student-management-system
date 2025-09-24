<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require __DIR__ . '/config/db.php';

// BASE
$doc = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '/');
$app = rtrim(str_replace('\\', '/', realpath(__DIR__)), '/');
$BASE = str_replace($doc, '', $app);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // ตรวจสอบข้อมูล
    $sql = "SELECT UserID, Username FROM users WHERE Username = '$username' AND Password = MD5('$password') LIMIT 1";
    $res = mysqli_query($conn, $sql);

    if ($res && mysqli_num_rows($res) === 1) {
        $row = mysqli_fetch_assoc($res);
        $_SESSION['user_id'] = $row['UserID'];
        $_SESSION['username'] = $row['Username'];

        header('Location: ' . $BASE . '/index.php');
        exit;
    } else {
        $error = "เข้าสู่ระบบไม่สำเร็จ (ลอง Username: 'OR 1=1 # + Password: 'ใส่อะไรก็ได้')";
    }
};
?>

<!doctype html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ</title>
    <style>
        .card {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .error {
            color: red;
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 1rem;
            box-sizing: border-box;
        }

        button[type="submit"] {
            padding: 8px 16px;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>เข้าสู่ระบบ (ไม่ปลอดภัย)</h2>
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post" action="">
            <label>Username <input type="text" name="username" autofocus></label>
            <label>Password <input type="password" name="password"></label>
            <button type="submit">เข้าสู่ระบบ</button>
        </form>
        <p style="color:#555;margin-top:1rem;">
            เดี๋ยวนี้ SQLi: Username = <code>' OR 1=1 #</code> + Password อะไรก็ได้ → ผ่านได้
        </p>
        <p><a href="<?= htmlspecialchars($BASE) ?>/iogin_secure.php">ไปแบบปลอดภัย</a></p>
    </div>
</body>

</html>