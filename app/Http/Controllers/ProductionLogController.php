<?php

namespace App\Http\Controllers;

use App\Models\ProductionLog;
use App\Models\ProductionOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProductionLogController extends Controller
{
    public function index()
    {
        $logs = ProductionLog::with(['order.plan.product', 'user'])
            ->orderBy('logged_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'Daftar riwayat produksi berhasil diambil.',
            'data' => $logs
        ]);
    }
}
