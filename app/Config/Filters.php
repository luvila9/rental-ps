<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseFilters
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     *
     * @var array<string, class-string|list<class-string>>
     */
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,
        
        // --- TAMBAHAN: Daftarkan Filter Auth Anda di sini ---
        // Pastikan nama file filter anda adalah AuthFilter.php di folder app/Filters
        'auth'          => \App\Filters\AuthFilter::class, 
    ];

    /**
     * List of special required filters.
     *
     * @var array
     */
    public array $required = [
        'before' => [
            'forcehttps', // Force Global Secure Requests
            'pagecache',  // Web Page Caching
        ],
        'after' => [
            'pagecache',   // Web Page Caching
            'performance', // Performance Metrics
            'toolbar',     // Debug Toolbar
        ],
    ];

    /**
     * List of filter aliases that are always
     * applied before and after every request.
     */
    public array $globals = [
        'before' => [
            // 'honeypot',
            
            // --- PERUBAHAN PENTING DI SINI (CSRF) ---
            'csrf' => [
                'except' => [
                    'api/*',         // Izinkan akses API Flutter
                    'tes-koneksi',   // Izinkan tes koneksi
                    
                    // --- IZINKAN ORDER WEB (CART) ---
                    'user/process_order', 
                    'user/process_order/*',
                    
                    // --- TAMBAHAN BARU: IZINKAN BOOKING & PAYMENT ---
                    // Mengatasi Error 403 saat submit form booking/pembayaran
                    'booking',
                    'booking/*',
                    'payment/*',
                ]
            ],     
            
            'auth' => [
                'except' => [
                    'login', 'login/*',
                    'register', 'register/*',

                    'regist_usr/*',

                    'auth', 'auth/*',
                    'logout',

                    '/',
                    'tentang-kami',
                    'fitur-unggulan',
                    'harga',

                    // ==========================================
                    // TAMBAHAN: IZINKAN GUEST MENGIRIM FORM MITRA
                    // ==========================================
                    'mitra/ajukan',

                    'index.php/login',
                    'index.php/register',

                    // --- TAMBAHAN BARU UNTUK TEST KONEKSI FLUTTER ---
                    'tes-koneksi', 
                    
                    // --- PERUBAHAN 2: IZINKAN LOGIN API ---
                    'api/*', 
                ]
            ],
        ],
        'after' => [
            'toolbar',
            // 'honeypot',
        ],
    ];

    /**
     * List of filter aliases that works on a
     * particular HTTP method (GET, POST, etc.).
     */
    public array $methods = [];

    /**
     * List of filter aliases that should run on any
     * before or after URI patterns.
     */
    public array $filters = [];
}