<?php

namespace App\Http\Controllers;

use App\Models\ProductionPlan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ProductionPlanController extends Controller
{
    public function index()
    {
        $plans = ProductionPlan::with(['product', 'approver'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'Daftar rencana produksi berhasil diambil',
            'data' => $plans
        ]);
    }

    /**
     * Staff PPIC membuat rencana produksi
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'planned_quantity' => 'required|integer|min:1',
        ]);

        $plan = ProductionPlan::create([
            'product_id' => $request->product_id,
            'planned_quantity' => $request->planned_quantity,
            'created_by' => Auth::id(),
            'status' => 'draft',
        ]);

        return response()->json([
            'message' => 'Rencana produksi berhasil dibuat',
            'data' => $plan
        ]);
    }

    public function destroy($id)
    {
        $plan = ProductionPlan::find($id);

        if (!$plan) {
            return response()->json(['message' => 'Rencana produksi tidak ditemukan.'], 404);
        }

        if ($plan->created_by !== auth()->id()) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin untuk menghapus rencana ini.'
            ], 403);
        }

        if ($plan->status !== 'draft') {
            return response()->json([
                'message' => 'Rencana hanya bisa dihapus jika masih berstatus draft.'
            ], 400);
        }

        $plan->delete();

        return response()->json([
            'message' => 'Rencana produksi berhasil dihapus.'
        ]);
    }

    public function submit($id)
    {
        $plan = ProductionPlan::find($id);

        if (!$plan) {
            return response()->json(['message' => 'Rencana produksi tidak ditemukan.'], 404);
        }

        if ($plan->created_by !== auth()->id()) {
            return response()->json(['message' => 'Anda tidak memiliki izin untuk mengajukan rencana ini.'], 403);
        }

        if ($plan->status !== 'draft') {
            return response()->json(['message' => 'Rencana sudah diajukan atau diproses.'], 400);
        }

        $plan->update(['status' => 'waiting_approval']);

        return response()->json(['message' => 'Rencana dikirim untuk persetujuan.']);
    }

    public function approve($id)
    {
        $plan = ProductionPlan::find($id);

        if (!$plan) {
            return response()->json(['message' => 'Rencana produksi tidak ditemukan.'], 404);
        }

        if ($plan->status !== 'waiting_approval') {
            return response()->json(['message' => 'Rencana tidak dalam status menunggu persetujuan.'], 400);
        }

        if ($plan->productionOrder) {
            return response()->json(['message' => 'Rencana produksi sudah memiliki order produksi.'], 400);
        }

        $approvedAt = Carbon::now();
        $duration_days = 7;
        $deadline = $this->calculateDeadline($approvedAt, $duration_days);

        $plan->update([
            'approved_by' => Auth::id(),
            'approved_at' => $approvedAt,
            'deadline' => $deadline,
            'duration_days' => $duration_days,
            'status' => 'processed',
        ]);

        $plan->productionOrder()->create();

        return response()->json([
            'message' => 'Rencana produksi disetujui dan diteruskan ke proses produksi.',
            'data' => $plan->load('productionOrder'),
        ]);
    }

    public function reject($id, Request $request)
    {
        $plan = ProductionPlan::find($id);

        if (!$plan) {
            return response()->json(['message' => 'Rencana produksi tidak ditemukan.'], 404);
        }

        if ($plan->status !== 'waiting_approval') {
            return response()->json(['message' => 'Rencana tidak dalam status menunggu persetujuan.'], 400);
        }

        $plan->update([
            'approved_by' => Auth::id(),
            'status' => 'rejected',
        ]);

        return response()->json([
            'message' => 'Rencana produksi ditolak.',
            'data' => $plan
        ]);
    }

    private function calculateDeadline(Carbon $start, $days)
    {
        $deadline = $start->copy();
        $added = 0;

        while ($added < $days) {
            $deadline->addDay();
            if (!$deadline->isSunday()) {
                $added++;
            }
        }

        return $deadline->toDateString();
    }
}
