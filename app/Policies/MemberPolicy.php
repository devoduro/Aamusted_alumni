<?php

namespace App\Policies;

use App\Models\Member;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class MemberPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any members.
     */
    public function viewAny(User $user)
    {
        return true; // Public directory access
    }

    /**
     * Determine whether the user can view the member.
     */
    public function view(User $user, Member $member)
    {
        // Can view if profile is public, or it's their own profile, or they're admin
        return $member->profile_public || 
               $user->id === $member->id || 
               $user->hasRole(['admin', 'super-admin']);
    }

    /**
     * Determine whether the user can create members.
     */
    public function create(User $user)
    {
        return $user->hasRole(['admin', 'super-admin']);
    }

    /**
     * Determine whether the user can update the member.
     */
    public function update(User $user, Member $member)
    {
        // Can update their own profile or admin can update any
        return $user->id === $member->id || 
               $user->hasRole(['admin', 'super-admin']);
    }

    /**
     * Determine whether the user can delete the member.
     */
    public function delete(User $user, Member $member)
    {
        return $user->hasRole(['admin', 'super-admin']);
    }

    /**
     * Determine whether the user can verify the member.
     */
    public function verify(User $user, Member $member)
    {
        return $user->hasRole(['admin', 'super-admin']) && !$member->is_verified;
    }

    /**
     * Determine whether the user can view member's private information.
     */
    public function viewPrivateInfo(User $user, Member $member)
    {
        return $user->id === $member->id || 
               $user->hasRole(['admin', 'super-admin']);
    }
}
