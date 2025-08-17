<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $statsResponse = Http::get('http://localhost:8080/api/dashboard/stats');
        $stats = $statsResponse->successful() ? $statsResponse->json() : [];

        $pembelianResponse = Http::get('http://localhost:8080/api/dashboard/pembelian-terakhir');
        $pembelianTerakhir = $pembelianResponse->successful() ? $pembelianResponse->json() : [];

        return view('dashboard', [
            'stats' => $stats,
            'pembelianTerakhir' => $pembelianTerakhir,
        ]);
    }
}