<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>บัญชีออมทรัพย์ (AJAX)</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        th, td {
            padding: 8px 12px;
            border: 1px solid #ccc;
        }
        th {
            background: #f5f5f5;
        }
        h2, #loader {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>ข้อมูลสมาชิก</h2>
<div id="profile-area" style="margin: 20px auto; width: 80%; border: 1px solid #ccc; padding: 10px;"></div>

    <h2>บัญชีออมทรัพย์ของสมาชิก</h2>
    <div style="text-align: center;">
        <input type="text" id="mem_id" placeholder="ป้อน Member ID" />
        <button onclick="loadAccounts()">ค้นหา</button>
    </div>
    <div id="loader" style="display:none;">กำลังโหลดข้อมูล...</div>
    <table id="account-table" style="display:none;">
        <thead>
            <tr>
                <th>เลขที่บัญชี</th>
                <th>ประเภทบัญชี</th>
                <th>ยอดคงเหลือ</th>
                <th>ยอดใช้ได้</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <script>
function loadAccounts() {
    const memId = document.getElementById('mem_id').value;
    if (!memId) {
        alert("กรุณาใส่ Member ID");
        return;
    }

    document.getElementById('loader').style.display = 'block';
    document.getElementById('account-table').style.display = 'none';
    document.getElementById('profile-area').innerHTML = '';

    // โหลดข้อมูลสมาชิกmeber
    fetch(`/api/member/${memId}`)
        .then(res => res.json())
        .then(profile => {
            let html = `
                <strong>ชื่อ:</strong> ${profile.fullname} <br>
                <strong>รหัสพนักงาน:</strong> ${profile.empid} <br>
                <strong>ประเภทสมาชิก:</strong> ${profile.memtype} <br>
                <strong>ที่อยู่:</strong> ${profile.address} ต.${profile.tumbol} อ.${profile.district_name} จ.${profile.province_name} ${profile.zip_code} <br>
                <strong>หุ้นสะสม:</strong> ${parseFloat(profile.shr_sum_bth).toFixed(2)} บาท <br>
            `;
            document.getElementById('profile-area').innerHTML = html;
        });

    // โหลดบัญชีออมทรัพย์
    fetch(`/api/saving-accounts/${memId}`)
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector('#account-table tbody');
            tbody.innerHTML = '';

            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4">ไม่พบข้อมูลบัญชี</td></tr>';
            } else {
                data.forEach(acc => {
                    tbody.innerHTML += `
                        <tr>
                            <td>${acc.account_no}</td>
                            <td>${acc.acc_desc}</td>
                            <td>${parseFloat(acc.balance).toFixed(2)}</td>
                            <td>${parseFloat(acc.available).toFixed(2)}</td>
                        </tr>
                    `;
                });
            }

            document.getElementById('account-table').style.display = 'table';
            document.getElementById('loader').style.display = 'none';
        })
        .catch(error => {
            alert('เกิดข้อผิดพลาดในการโหลดข้อมูล');
            document.getElementById('loader').style.display = 'none';
        });
}
    </script>
</body>
</html>
