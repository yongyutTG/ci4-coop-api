<?php

namespace App\Filters;

use App\Models\ApiKeyModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class ApiKeyAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
       
        $apiKey = $request->getHeaderLine('X-API-Key'); // รับค่า API Key จาก Header
        
        if (!$apiKey) {
            return service('response')->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized ไม่พบ API Key'
            ])->setStatusCode(401);
        }

        // ตรวจสอบ API Key ในฐานข้อมูล
        // $apiKeyModel = new ApiKeyModel();
        // if (!$apiKeyModel->verifyApiKey($apiKey)) {
        //     return service('response')->setJSON([
        //         'status' => 'error',
        //         'message' => 'API Key ไม่ถูกต้อง'
        //     ])->setStatusCode(403);
        // }
         // ตรวจสอบ API Key กับค่าใน .env
         if ($apiKey !== env('API_KEY')) {
            return service('response')->setJSON([
                'status' => 'error',
                'message' => 'API Key ไม่ถูกต้อง'
            ])->setStatusCode(403);
        }

        // API Key ถูกต้อง ให้ทำงานต่อ
        return true;
       
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
