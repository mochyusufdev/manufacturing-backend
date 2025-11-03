<?php

namespace App\Http\Controllers;

use App\Models\ProductionOrder;
use App\Models\ProductionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProductionOrderController extends Controller
{
    public function index()
    {
        $orders = ProductionOrder::with(['plan.product'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'Daftar order produksi berhasil diambil.',
            'data' => $orders
        ]);
    }

    /**
     * GET /api/production-orders/{id}
     * Detail order produksi
     */
    public function show($id)
    {
        $order = ProductionOrder::with(['plan.product', 'logs.user'])->find($id);

        if (!$order) {
            return response()->json(['message' => 'Order produksi tidak ditemukan.'], 404);
        }

        return response()->json([
            'message' => 'Detail order produksi berhasil diambil.',
            'data' => $order
        ]);
    }

    public function start($id)
    {
        $order = ProductionOrder::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order produksi tidak ditemukan.'], 404);
        }

        if ($order->status !== 'waiting') {
            return response()->json(['message' => 'Order tidak dapat dimulai karena statusnya bukan waiting.'], 400);
        }

        $order->update([
            'status' => 'in_progress',
            'start_date' => Carbon::now(),
        ]);

        ProductionLog::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'status' => 'in_progress',
            'logged_at' => Carbon::now(),
        ]);

        return response()->json([
            'message' => 'Order produksi telah dimulai.',
            'data' => $order
        ]);
    }


    public function complete(Request $request, $id)
    {
        $request->validate([
            'actual_quantity' => 'required|integer|min:0',
            'reject_quantity' => 'required|integer|min:0',
        ]);

        $order = ProductionOrder::with('plan')->find($id);

        if (!$order) {
            return response()->json(['message' => 'Order produksi tidak ditemukan.'], 404);
        }

        if ($order->status !== 'in_progress') {
            return response()->json(['message' => 'Order hanya bisa diselesaikan jika sedang dalam proses.'], 400);
        }

        $order->update([
            'status' => 'completed',
            'end_date' => Carbon::now(),
            'actual_quantity' => $request->actual_quantity,
            'reject_quantity' => $request->reject_quantity,
        ]);

        ProductionLog::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'status' => 'completed',
            'logged_at' => Carbon::now(),
        ]);

        return response()->json([
            'message' => 'Order produksi telah diselesaikan.',
            'data' => $order
        ]);
    }
}
