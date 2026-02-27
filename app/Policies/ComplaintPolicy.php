<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ComplaintPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return in_array($user->role, ['super_admin', 'auditor', 'department_admin', 'supervisor', 'officer', 'clerk']);
    }

    public function view(User $user, Complaint $complaint)
    {
        if ($user->role === 'super_admin' || $user->role === 'auditor') {
            return true;
        }

        if ($user->role === 'citizen') {
            return $user->id === $complaint->citizen_id;
        }

        // Department matching
        if ($user->department_id === $complaint->department_id) {
            if ($user->role === 'department_admin') return true;
            if ($user->role === 'supervisor') {
                return $user->subdivision_id === null || $user->subdivision_id === $complaint->subdivision_id;
            }
            if ($user->role === 'officer') {
                return $user->id === $complaint->assigned_to || $user->subdivision_id === $complaint->subdivision_id;
            }
        }

        return false;
    }

    public function create(User $user)
    {
        return true; // Citizens and clerks can create
    }

    public function update(User $user, Complaint $complaint)
    {
        if (in_array($user->role, ['super_admin', 'department_admin', 'supervisor'])) {
            return true;
        }

        if ($user->role === 'officer' && $user->id === $complaint->assigned_to) {
            return true;
        }

        return false;
    }
}
