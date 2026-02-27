<?php

namespace App\Services;

use App\Models\Complaint;
use App\Models\SlaRule;
use Carbon\Carbon;

class SlaService
{
    /**
     * Calculate ETA based on subdivision and priority
     *
     * @param string $subdivisionId
     * @param string $priority
     * @return Carbon|null
     */
    public function calculateEta(string $subdivisionId, string $priority): ?Carbon
    {
        $rule = SlaRule::where('subdivision_id', $subdivisionId)
            ->where('priority', $priority)
            ->first();

        if (!$rule) {
            return null; // fallback or default
        }

        return now()->addHours($rule->resolution_time_hours);
    }

    /**
     * Check if a complaint has breached its SLA
     *
     * @param Complaint $complaint
     * @return void
     */
    public function checkSla(Complaint $complaint)
    {
        if (in_array($complaint->status, ['Resolved', 'Closed', 'Rejected'])) {
            return;
        }

        if ($complaint->eta && now()->greaterThan($complaint->eta)) {
            if ($complaint->sla_status !== 'breached') {
                $complaint->update([
                    'sla_status' => 'breached',
                    'sla_breach_at' => now()
                ]);

                // Create audit
                AuditService::log('sla_breach', 'Complaint', $complaint->id);
                
                // TODO: Dispatch notification job to supervisors
            }
        }
    }
}
