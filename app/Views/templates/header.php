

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
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

 <!-- Bootstrap Bundle JS dropdown-->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- font Kanit -->
<link href="https://fonts.googleapis.com/css2?family=Kanit&display=swap" rel="stylesheet">

 <!-- ต้องเพิ่ม Font Awesome -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">


<!-- navbar -->
<link rel="stylesheet" href="css/navbar.css"> 
<!-- Home -->
<link rel="stylesheet" href="css/home.css"> 
<!-- Compare_risk_view -->
<link rel="stylesheet" href="css/compare_risk_view.css"> 
<!-- SearchMember -->
<link rel="stylesheet" href="css/SearchMember.css"> 

<link rel="stylesheet" href="css/new-member.css"> 

<link rel="stylesheet" href="css/all_member.css"> 

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>


<!-- Chart -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@1"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-colorschemes"></script>

<!-- toastr -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
