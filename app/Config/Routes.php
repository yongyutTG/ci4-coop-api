<?php
// Login 
$routes->post('auth/login', 'Auth::login');
$routes->get('/', 'Signin::index');
$routes->get('Signin', 'Signin::index');

$routes->post('home', 'Home::index');
   

// หน้า log
$routes->get('/log', 'LogViewer::index');



$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->get('/', 'Home::index');
 $routes->get('home', 'Home::index');
  
//หน้าHOme
$routes->group('Controllermember', function ($routes) { 
    // $routes->get('/', 'Api::index', ['filter' => 'apiKeyAuth','JWTAuth']);
    // $routes->get('(:num)', 'Api::show/$1', ['filter' => 'apiKeyAuth']);
    $routes->get('/', 'Controllermember::index');
    $routes->get('(:num)', 'Controllermember::show/$1');
    
    // $routes->post('create', 'Api::create', ['filter' => 'apiKeyAuth']);
    // $routes->put('update/(:num)', 'Api::update/$1', ['filter' => 'apiKeyAuth']);
    // $routes->delete('delete/(:num)', 'Api::delete/$1', ['filter' => 'apiKeyAuth']);
});

// api หน้า search
$routes->group('api', function($routes) {
    $routes->get('saving-accounts/(:num)', 'Api\search_member_controller::show/$1');  // แยกข้อมูลบัญชีเงินฝาก
    $routes->get('member/(:num)', 'Api\search_member_controller::MemberDetail/$1');  // แยกข้อมูลสมาชิก
    $routes->get('loan/(:num)', 'Api\search_member_controller::LoanDetail/$1');  // แยกข้อมูลเงินกู้
    $routes->get('stock/(:num)', 'Api\search_member_controller::StockDetail/$1');  // แยกข้อมูลหุ้น
   
});

// หน้าแสดงข้อมูลสมาชิกแบบเต็ม
$routes->group('api', function($routes){
    $routes->get('member-full/(:segment)', 'Api\member_controller::show/$1');
});


// หน้าแสดงข้อมูลสมาชิกทั้งหมด
$routes->get('all_member', 'all_member\allmemberController::index');



$routes->get('egp', 'egp\egpController::index');


// เปรียบเทียบความเสี่ยง
$routes->get('compare_risk_view', 'LoanCompare::index');
// $routes->get('/loanComparePdf', 'PdfExportController::ExportPdf');  ตัวอย่างการสร้าง pdf
$routes->get('/loanComparePdf', 'LoanCompare::ExportPdf');
$routes->get('/loanCompareExcel', 'LoanCompare::exportExcel');



//Jwt token
$routes->post('jwt/create-token', 'JwtController::createToken');
$routes->post('jwt/verify-token', 'JwtController::verifyToken');

// หักเงินกู้ผ่านบัญชี
$routes->get('loanreport', 'LoanReport::index');
$routes->post('loanreport/result', 'LoanReport::result');
$routes->match(['get', 'post'], 'loanreport', 'LoanReport::index');



// หน้า api_action
// $routes->resource('api'); //รองรับ RESTful API
// $routes->get('api', 'ApiController::index'); //เส้นทางเรียก API
$routes->group('api', function ($routes) {
   
    $routes->post('create-api-key', 'ApiKeyController::createApiKey');
    $routes->get('validate-api-key', 'ApiKeyController::validateApiKey');

   



    // $routes->get('/', 'Api::index', ['filter' => 'JWTAuth','apiKeyAuth']);
    $routes->get('/', 'Api::index');
     $routes->get('(:num)', 'Api::show/$1', ['filter' => 'apiKeyAuth']);
    $routes->post('create', 'Api::create', ['filter' => 'apiKeyAuth']);
    $routes->put('update/(:num)', 'Api::update/$1', ['filter' => 'apiKeyAuth']);
    $routes->delete('delete/(:num)', 'Api::delete/$1', ['filter' => 'apiKeyAuth']);
});

$routes->get('api/membermaster/search', 'Api\new_member_controller::search');




$routes->get('/getAccounts', 'Controllermember::etmem');



$routes->get('news/(:segment)', 'News::view/$1');  
$routes->get('(:any)','Pages::view/$1');


// กำลังแก้ หน้าเปรียบเทียบความเสี่ยงรายเดือน
$routes->get('loan-compare', 'LoanCompareController::index');
// $routes->post('loan-compare/fetch', 'LoanCompareController::fetchData');
$routes->post('loan-compare/fetch', 'LoanCompareController::fetchDataJson'); // fetch ดึงข้อมูล JSON สำหรับเปรียบเทียบเงินกู้


