<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Services\AuditService;
use App\Services\SlaService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ComplaintController extends Controller
{
    protected $slaService;

    public function __construct(SlaService $slaService)
    {
        $this->slaService = $slaService;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|uuid',
            'subdivision_id' => 'nullable|uuid',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'nullable|in:Low,Medium,High,Critical'
        ]);

        $priority = $validated['priority'] ?? 'Low';
        $eta = null;

        if (!empty($validated['subdivision_id'])) {
            $eta = $this->slaService->calculateEta($validated['subdivision_id'], $priority);
        }

        $complaint = Complaint::create([
            'reference_number' => strtoupper(Str::random(10)),
            'citizen_id' => auth()->user() && auth()->user()->role === 'citizen' ? auth()->id() : null,
            'clerk_id' => auth()->user() && in_array(auth()->user()->role, ['clerk', 'officer', 'department_admin', 'super_admin']) ? auth()->id() : null,
            'department_id' => $validated['department_id'],
            'subdivision_id' => $validated['subdivision_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $priority,
            'eta' => $eta,
            'status' => 'Pending'
        ]);

        AuditService::log('created_complaint', 'Complaint', $complaint->id);

        return response()->json([
            'message' => 'Complaint submitted successfully',
            'reference_number' => $complaint->reference_number
        ], 201);
    }

    public function updateStatus(Request $request, Complaint $complaint)
    {
        $validated = $request->validate([
            'status' => 'required|in:Assigned,In Progress,Resolved,Closed,Rejected',
            'notes' => 'nullable|string'
        ]);

        $oldStatus = $complaint->status;
        $newStatus = $validated['status'];

        $complaint->status = $newStatus;
        
        if (in_array($newStatus, ['Resolved', 'Closed'])) {
            $complaint->resolved_at = now();
        }

        $complaint->save();

        // Save History
        $complaint->updates()->create([
            'user_id' => auth()->id(),
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'notes' => $validated['notes'] ?? null
        ]);

        AuditService::log('status_updated', 'Complaint', $complaint->id, [
            'old_status' => $oldStatus,
            'new_status' => $newStatus
        ]);

        return response()->json(['message' => 'Status updated successfully']);
    }
}
