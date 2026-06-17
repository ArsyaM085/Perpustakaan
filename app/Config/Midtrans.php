<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Midtrans extends BaseConfig
{
    public string $serverKey  = '';
    public string $clientKey  = '';
    
    // true = sandbox/testing, false = production
    public bool $isProduction = false;
    
    // Biaya sewa per buku (dalam rupiah)
    public int $biayaSewa = 5000;
    
    // Denda per hari keterlambatan
    public int $dendaPerHari = 1000;

    public function __construct()
    {
        $this->serverKey = (string) env('MIDTRANS_SERVER_KEY', '');
        $this->clientKey = (string) env('MIDTRANS_CLIENT_KEY', '');
    }
}
