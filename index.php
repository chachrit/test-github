<?php
require_once 'functions.php';

// จัดการการส่งฟอร์ม (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    addData($_POST['title'], $_POST['amount'], $_POST['type']);
    header("Location: index.php");
    exit;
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