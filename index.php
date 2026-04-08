<?php
$file = 'data.json';
// 1. อ่านข้อมูลจาก JSON มาแปลงเป็น Array ใน PHP
$data = json_decode(file_get_contents($file), true);

// 2. Logic การคำนวณยอดคงเหลือ
$balance = 0;
foreach ($data as $item) {
    if ($item['type'] == 'income') $balance += $item['amount'];
    else $balance -= $item['amount'];
}

// 3. Logic การบันทึกข้อมูล (เมื่อมีการกดปุ่ม Save)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newItem = [
        'title' => $_POST['title'],
        'amount' => (float)$_POST['amount'],
        'type' => $_POST['type']
    ];
    $data[] = $newItem; // เพิ่มข้อมูลใหม่ต่อท้าย
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT)); // เซฟกลับลงไฟล์
    header("Location: index.php"); // รีเฟรชหน้า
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
        <?php endforeach; ?>
    </ul>
</body>
</html>