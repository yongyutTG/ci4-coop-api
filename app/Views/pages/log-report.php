<?php

$logFile = APPPATH . '../writable/logs/log-2025-07-11.log';
$lines = [];
if (file_exists($logFile)) {
    $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

} else {
    echo "ไม่พบไฟล์ log: " . htmlspecialchars($logFile);
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายงาน Log</title>
    <style>
        body { font-family: Tahoma, Arial, sans-serif; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 4px 8px; }
        th { background: #eee; }
        .success { color: green; }
        .error { color: red; }
        .info { color: #333; }
    </style>
</head>
<body>
    <h2>รายงาน Log (<?= htmlspecialchars(basename($logFile)) ?>)</h2>
    <form method="get">
        <input type="text" name="q" placeholder="ค้นหา..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
        <button type="submit">ค้นหา</button>
    </form>
    <table>
        <thead>
            <tr>
                <th>เวลา</th>
                <th>ประเภท</th>
                <th>ข้อความ</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $q = isset($_GET['q']) ? trim($_GET['q']) : '';
        foreach ($lines as $line) {
            if ($q && stripos($line, $q) === false) continue;
            preg_match('/^([A-Z]+) - ([\d\- :]+) --> (.+)$/', $line, $m);
            if ($m) {
                $type = $m[1];
                $time = $m[2];
                $msg = $m[3];
            } else {
                $type = '';
                $time = '';
                $msg = $line;
            }
            $class = 'info';
            if (stripos($msg, 'สำเร็จ') !== false || stripos($msg, 'Success') !== false) $class = 'success';
            if (stripos($msg, 'ไม่พบ') !== false || stripos($msg, 'Error') !== false || stripos($msg, 'CRITICAL') !== false) $class = 'error';
            echo "<tr><td>$time</td><td>$type</td><td class='$class'>" . htmlspecialchars($msg) . "</td></tr>";
        }
        ?>
        </tbody>
    </table>
</body>
</html>