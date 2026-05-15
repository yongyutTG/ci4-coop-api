<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseConfig
{
    public array $globals = [
        'before' => [
            // 'honeypot',
            // 'csrf',
            // 'invalidchars',
           
        ],
        'after' => [
            // 'toolbar',
            // 'honeypot',
            // 'secureheaders',
        ],
    ];
    public $aliases = [
        'JWTAuth' => \App\Filters\JWTAuth::class,
        'apiKeyAuth' => \App\Filters\ApiKeyAuth::class,
       
        
    ];
    
    // public $globals = [
    //     'before' => [ ],
    //     'after' => [],
    // ];
   
    public array $filters = [
        
        // 'JWTAuth' => [
        //     'before' => [
        //         'api',  // ให้ตรวจสอบเฉพาะ API ที่ต้องการป้องกัน
        //         'api',
        //     ]
        //     ],
        'apiKeyAuth' => [
            'before' => [
                'api',  // ให้ตรวจสอบเฉพาะ API ที่ต้องการป้องกัน
                'api',
            ]
        ], 
       
     ];
    
    
  
    
   }
