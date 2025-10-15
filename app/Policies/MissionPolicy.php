<?php

namespace App\Policies;

use App\Models\Mission;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MissionPolicy
{
    public function view(User $user, Mission $mission)
    {
        return $user->id === $mission->user_id || $user->id === $mission->supervisor_id
            ? Response::allow()
            : Response::deny('You do not have permission to view this mission.');
    }

    public function supervisorConfirm(User $user, Mission $mission)
    {
        return $user->id === $mission->supervisor_id
            ? Response::allow()
            : Response::deny('Only the supervisor can approve this mission.');
    }

    public function destinationConfirm(User $user, Mission $mission)
    {
        // This would need to be customized based on how you identify destination institution users
        return $user->function === 'destination_institution' || $user->is_supervisor
            ? Response::allow()
            : Response::deny('Only destination institution staff can confirm this.');
    }
}