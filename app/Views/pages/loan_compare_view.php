<!DOCTYPE html>
<html>
<head>
    <title>เปรียบเทียบเงินกู้</title>
    <style>
        body { font-family: Arial; }
        #result ul { list-style: none; padding-left: 0; }
        li { margin: 5px 0; }
    </style>
</head>
<body>
    <h2>หน้ารายงานเปรียบเทียบเงินกู้</h2>

    <button id="fetchBtn">ดึงข้อมูล</button>

    <div id="result"></div>

    <script>
        document.getElementById('fetchBtn').addEventListener('click', function () {
            fetch('<?= base_url('loan-compare/fetch') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                const result = document.getElementById('result');
                let html = `
                    <h3>ข้อมูลประจำวันที่ ${data.date_thai}</h3>
                    <ul>
                        <li>เงินกู้ฉุกเฉิน: ${formatNumber(data.amount1)} บาท</li>
                        <li>เงินกู้สามัญ: ${formatNumber(data.amount2)} บาท</li>
                        <li>เงินกู้พิเศษ: ${formatNumber(data.amount3)} บาท</li>
                        <li>เงินกู้บุคคลค้ำ: ${formatNumber(data.amount4)} บาท</li>
                        <li>หุ้นสะสม: ${formatNumber(data.shr_sum_bth)} บาท</li>
                        <li>รวมยอดเงินกู้: ${formatNumber(data.sum_amount)} บาท</li>
                        <li>รวมสัญญาค้ำ (re): ${formatNumber(sumArray(data.re))} บาท</li>
                        <li>รวมสัญญาตนเอง (main): ${formatNumber(sumArray(data.main))} บาท</li>
                        <li><strong>รวมยอดทั้งหมด:</strong> ${formatNumber(data.sum_all_total)} บาท</li>
                    </ul>
                `;
                result.innerHTML = html;
            })
            .catch(error => {
                console.error('เกิดข้อผิดพลาด:', error);
            });
        });

        function formatNumber(num) {
            return Number(num).toLocaleString('th-TH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function sumArray(arr) {
            return arr.reduce((a, b) => a + Number(b), 0);
        }
    </script>
</body>
</html>
