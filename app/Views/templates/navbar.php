

<?php
$db = \Config\Database::connect();
$dbName = $db->database;

$query = $db->query("SELECT CONVERT(varchar(19), GETDATE(), 120) AS [db_date]");
$row = $query->getRow();

if ($row && isset($row->db_date)) {
    $date = new \DateTime($row->db_date);
    $data['dbDate'] = $date->format('d/m/Y H:i:s'); // 20/10/2025 22:10:31
} else {
    $data['dbDate'] = '-';
}

?>

<?php $uri = service('uri'); 

$segment = $uri->getSegment(1);
$activeMemberMenu = in_array($segment, ['search-member', 'new_member', 'all_member']) ? 'active text-primary fw-bold' : 'text-white';
?>
<nav class="navbar navbar-expand-lg bg-light p-0 fixed-top">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <!-- ฝั่งซ้าย: โลโก้และชื่อ -->
        <a class="navbar-brand text-dark fw-bold d-flex align-items-center">
            <img src="images/logo_coop.png" alt="Logo" width="50" height="50" class="ms-3 align-self-center">
            <div class="d-flex flex-column">
                <span class="coop-title"> สหกรณ์ออมทรัพย์พนักงานบริษัท การบินไทย จำกัด</span>
                <small class="coop-subtitle">
                    เป็นสหกรณ์ออมทรัพย์ที่มั่นคง โปร่งใส ก้าวไกลด้วยเทคโนโลยี เอื้ออาทรต่อสมาชิกและสังคม
                </small>
            </div>
        </a>

        <div>
            <div >
                <a>
                    <div>
                        ฐานข้อมูล: <?= esc($dbName ?? '-') ?>
                        วันที่-เวลา: <span id="realtime-clock"><?= esc($data['dbDate']) ?></span>
                    </div>
                </a>      
        </div>
</nav>

<nav class="navbar navbar-expand-lg bg-color-navbar p-3 fixed-top">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon bg-light"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto flex-column flex-lg-row">
                <li class="nav-item">
                    <a href="/home" class="nav-link <?= ($uri->getSegment(1) === 'home') ? 'active text-primary fw-bold' : 'text-white' ?>">
                        <i class="fa fa-home"></i> หน้าหลัก
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= $activeMemberMenu ?>" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-person-badge"></i> ข้อมูลสมาชิก
                    </a>  
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item <?= ($uri->getSegment(1) === 'search-member') ? 'active text-primary fw-bold' : '' ?>" href="search-member">สอบถามสมาชิกทะเบียนหุ้น</a></li>
                        <li><a class="dropdown-item <?= ($uri->getSegment(1) === 'new_member') ? 'active text-primary fw-bold' : '' ?>" href="new_member">จำนวนสมาชิกสมัครใหม่</a></li>
                        <li><a class="dropdown-item <?= ($uri->getSegment(1) === 'all_member') ? 'active text-primary fw-bold' : '' ?>" href="/all_member">จำนวนสมาชิกทั้งหมด</a></li>
                        <li><a class="dropdown-item <?= ($uri->getSegment(1) === 'egp') ? 'active text-primary fw-bold' : '' ?>" href="/egp">ข้อมูล EGP</a></li>
                    </ul>
                </li>
               
                <li class="nav-item">
                    <a class="nav-link <?= ($uri->getSegment(1) === 'saving_accounts_ajax') ? 'active text-primary fw-bold' : 'text-white' ?>" href="/saving_accounts_ajax">
                        <i class="bi bi-pencil-square"></i> เงินฝาก
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= ($uri->getSegment(1) === 'compare_risk_view') ? 'active text-primary fw-bold' : 'text-white' ?>" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-file-earmark-text"></i> รายงาน
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item <?= ($uri->getSegment(2) === 'compare_risk_view') ? 'active text-primary fw-bold' : '' ?>" href="/compare_risk_view">ข้อมูลเปรียบเทียบความเสี่ยง</a></li>
                        <li><a class="dropdown-item <?= ($uri->getSegment(2) === 'loan_compare_view') ? 'active text-primary fw-bold' : '' ?>" href="/loan_compare_view">ข้อมูลเปรียบเทียบความเสี่ยงรายเดือน</a></li>
                        <li><a class="dropdown-item <?= ($uri->getSegment(2) === 'profile') ? 'active text-primary fw-bold' : '' ?>" href="/report/profile">ข้อมูลส่วนตัว</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($uri->getSegment(1) === 'tot') ? 'active text-primary fw-bold' : 'text-white' ?>" href="/tot">
                        <i class="bi bi-graph-up-arrow"></i> กองทุน
                    </a>
                </li>
                <?php for ($i = 1; $i <= 4; $i++) : ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($uri->getSegment(1) === 'compare_risk_view' && $uri->getSegment(2) == $i) ? 'active text-primary fw-bold' : 'text-white' ?>" href="/compare_risk_view<?= $i ?>">
                            <i class="bi bi-ui-checks"></i> ประเมินความเสี่ยง <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>

            <div class="dropdown ms-lg-3 mt-2 mt-lg-0">
                
                <a class="btn btn-light dropdown-toggle" href="#" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars('ยงยุทธ วัชรพงศ์เมธี') ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> โปรไฟล์</a></li>
                    <li><a class="dropdown-item text-danger" href="/logout"><i class="bi bi-box-arrow-right"></i> ออกจากระบบ</a></li>
                </ul>
            </div>
            
        </div>
    </div>
</nav>
<script>
  function updateClock() {
    const now = new Date();
    const options = {
      year: 'numeric', month: '2-digit', day: '2-digit',
      hour: '2-digit', minute: '2-digit', second: '2-digit',
      hour12: false
    };
    const formatted = now.toLocaleString('th-TH', options).replace(',', '');
    document.getElementById('realtime-clock').innerText = formatted;
  }

  setInterval(updateClock, 1000); // เรียกทุก 1 วินาที
  updateClock(); // เรียกทันทีตอนโหลดหน้า
</script>
