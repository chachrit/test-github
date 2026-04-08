<?php
require_once 'functions.php';

$error = "";
// จัดการการส่งฟอร์ม (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $result = addData($_POST['title'], $_POST['amount'], $_POST['type']);
    
    if ($result === true) {
        header("Location: index.php");
        exit;
    } else {
        $error = $result; // ถ้าไม่สำเร็จ เอาข้อความผิดพลาดมาเก็บไว้
    }
}

// จัดการการลบ (GET)
if (isset($_GET['delete'])) {
    deleteData($_GET['delete']);
    header("Location: index.php");
    exit;
}

$data = getAllData();

// คำนวณยอดคงเหลือ
$balance = 0;
foreach ($data as $item) {
    $balance += ($item['type'] == 'income') ? $item['amount'] : -$item['amount'];
}
?>

<!DOCTYPE html>
<html>
<body>
    <h1>ยอดเงินคงเหลือ: <?= number_format($balance) ?> บาท</h1>
    <?php if ($error): ?>
    <div style="color: red; background: #fee; padding: 10px; border: 1px solid red;">
        ⚠️ <?= $error ?>
    </div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="title" placeholder="รายการ" required>
        <input type="number" name="amount" placeholder="จำนวนเงิน" required>
        <select name="type">
            <option value="income">รายรับ</option>
            <option value="expense">รายจ่าย</option>
        </select>
        <button type="submit">บันทึก</button>
    </form>

    <hr>
    <ul>
        <?php foreach ($data as $item): ?>
            <li>
                <?= $item['title'] ?>: 
                <b style="color: <?= $item['type'] == 'income' ? 'green' : 'red' ?>">
                    <?= number_format($item['amount']) ?>
                </b>
            </li>
        <?php endforeach; 
        ?>
    </ul>
</body>
</html>