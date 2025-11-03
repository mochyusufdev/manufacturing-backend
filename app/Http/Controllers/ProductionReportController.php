<?php

namespace App\Http\Controllers;

use App\Models\ProductionOrder;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ProductionReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'period' => 'required|in:weekly,monthly',
            'date' => 'nullable|date',
        ]);

        $baseDate = $request->date ? Carbon::parse($request->date) : now();

        if ($request->period === 'weekly') {
            $start = $baseDate->copy()->startOfWeek();
            $end = $baseDate->copy()->endOfWeek();
        } else {
            $start = $baseDate->copy()->startOfMonth();
            $end = $baseDate->copy()->endOfMonth();
        }

        $orders = ProductionOrder::with(['plan.product'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'asc')
            ->get();

        $report = $orders->map(function ($order) {
            return [
                'order_id' => $order->id,
                'product_code' => $order->plan->product->product_code ?? '-',
                'product_name' => $order->plan->product->product_name ?? '-',
                'planned_quantity' => $order->plan->planned_quantity ?? 0,
                'actual_quantity' => $order->actual_quantity ?? 0,
                'reject_quantity' => $order->reject_quantity ?? 0,
                'status' => $order->status,
                'start_date' => $order->start_date,
                'end_date' => $order->end_date,
                'deadline' => $order->plan->deadline ?? null,
            ];
        });

        return response()->json([
            'message' => 'Laporan produksi berhasil diambil.',
            'period' => $request->period,
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'total_orders' => $orders->count(),
            'data' => $report
        ]);
    }

    public function showOrder($id)
    {
        $order = ProductionOrder::with([
            'plan.product',
            'plan.creator',
            'plan.approver',
            'logs.user'
        ])->find($id);

        if (!$order) {
            return response()->json(['message' => 'Order produksi tidak ditemukan.'], 404);
        }

        return response()->json([
            'message' => 'Laporan detail order produksi berhasil diambil.',
            'data' => [
                'order_id' => $order->id,
                'product_code' => $order->plan->product->product_code ?? '-',
                'product_name' => $order->plan->product->product_name ?? '-',
                'planned_quantity' => $order->plan->planned_quantity ?? 0,
                'actual_quantity' => $order->actual_quantity ?? 0,
                'reject_quantity' => $order->reject_quantity ?? 0,
                'status' => $order->status,
                'start_date' => $order->start_date,
                'end_date' => $order->end_date,
                'deadline' => $order->plan->deadline ?? null,
                'created_by' => $order->plan->creator->name ?? '-',
                'approved_by' => $order->plan->approver->name ?? '-',
                'logs' => $order->logs->map(function ($log) {
                    return [
                        'status' => $log->status,
                        'user' => $log->user->name ?? '-',
                        'logged_at' => $log->logged_at,
                    ];
                }),
            ]
        ]);
    }
}
