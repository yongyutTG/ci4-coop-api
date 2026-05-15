<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>บัญชีออมทรัพย์ของสมาชิก <?= esc($mem_id) ?></title>
    <style>
        table {
            border-collapse: collapse;
            width: 70%;
            margin: 20px auto;
        }
        th, td {
            padding: 8px 12px;
            border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background: #f2f2f2;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>บัญชีออมทรัพย์ของสมาชิก <?= esc($mem_id) ?></h2>
    <table>
        <thead>
            <tr>
                <th>เลขที่บัญชี</th>
                <th>ประเภทบัญชี</th>
                <th>ยอดคงเหลือ</th>
                <th>ยอดใช้ได้</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($accounts)): ?>
                <?php foreach ($accounts as $acc): ?>
                    <tr>
                        <td><?= esc($acc['account_no']) ?></td>
                        <td><?= esc($acc['acc_desc']) ?></td>
                        <td><?= number_format($acc['balance'], 2) ?></td>
                        <td><?= number_format($acc['available'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4">ไม่พบข้อมูลบัญชี</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
