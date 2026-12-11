<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Report\StoreReportRequest;
use App\Models\Report;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $reports = Report::query()
            ->where('reporter_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'reports' => $reports,
        ]);
    }

    public function store(StoreReportRequest $request): JsonResponse
    {
        if (!$request->filled('reason') || !$request->filled('note') || !$request->hasFile('proof')) {
            return response()->json([
                'message' => 'Report rejected. Please complete all required fields and attach proof.',
            ], 422);
        }

        if (!$request->file('proof')->isValid()) {
            return response()->json([
                'message' => 'Report rejected due to an invalid proof upload. Please try again.',
            ], 422);
        }

        $validated = $request->validated();
        $storedProofPath = $request->file('proof')->store('reports/proofs', 'public');

        $report = Report::create([
            'reporter_id' => $request->user()->id,
            'cause' => $validated['reason'],
            'description' => isset($validated['opinion_id'])
                ? '[Opinion #' . $validated['opinion_id'] . '] ' . $validated['note']
                : $validated['note'],
            'proof' => $storedProofPath,
        ]);

        return response()->json([
            'message' => 'Report submitted successfully.',
            'report' => $report,
        ], 201);
    }

    public function cancel(Request $request, Report $report): JsonResponse
    {
        if ((int) $report->reporter_id !== (int) $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        if (!$report->isCancelled) {
            $report->update([
                'isCancelled' => true,
            ]);
        }

        return response()->json([
            'message' => 'Report cancelled successfully.',
            'report' => $report->fresh(),
        ]);
    }
}
