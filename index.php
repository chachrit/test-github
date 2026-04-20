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
    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
<body class="bg-light">
    <div class="container py-5">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="display-6"><i class="bi bi-wallet2"></i> My Budget Tracker</h1>
            <div class="card bg-primary text-white p-3 shadow-sm">
                <h4 class="mb-0">Balance: <?= number_format($balance, 2) ?> THB</h4>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger shadow-sm"><?= $error ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Add Transaction</h5>
                        <form method="POST">
                            <input type="text" name="title" class="form-control mb-3" placeholder="Description" required>
                            <input type="number" name="amount" class="form-control mb-3" placeholder="Amount" step="0.01" required>
                            <select name="type" class="form-select mb-3">
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                            </select>
                            <button type="submit" class="btn btn-primary w-100">Save</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Transaction List</h5>
                        <table class="table table-hover table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data as $index => $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['title']) ?></td>
                                        <td>
                                            <span class="badge <?= $item['type'] == 'income' ? 'bg-success' : 'bg-danger' ?>">
                                                <?= $item['type'] == 'income' ? 'Income' : 'Expense' ?>
                                            </span>
                                        </td>
                                        <td class="<?= $item['type'] == 'income' ? 'text-success' : 'text-danger' ?>">
                                            <?= number_format($item['amount'], 2) ?>
                                        </td>
                                        <td class="text-muted small"><?= htmlspecialchars($item['date'] ?? '-') ?></td>
                                        <td>
                                            <a href="?delete=<?= $index ?>" class="btn btn-sm btn-outline-danger">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</body>
</html>