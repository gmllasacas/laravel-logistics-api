<?php

namespace App\Policies;

use App\Models\PackageSample;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PackageSamplePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view the saved package.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PackageSample  $packageSample
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, PackageSample $packageSample)
    {
        return $user->account->customer->id === $packageSample->customer_id;
    }

    /**
     * Determine whether the user can update the saved package.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PackageSample  $packageSample
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, PackageSample $packageSample)
    {
        return $user->account->customer->id === $packageSample->customer_id;
    }

    /**
     * Determine whether the user can delete the saved package.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PackageSample  $packageSample
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, PackageSample $packageSample)
    {
        return $user->account->customer->id === $packageSample->customer_id;
    }
}
