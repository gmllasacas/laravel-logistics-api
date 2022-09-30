<?php

namespace App\Repositories;

use App\Exceptions\CreateException;
use App\Models\PasswordReset;
use App\Models\ServiceSubscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserRepository
{
    /**
     * Set/Reset User password
     *
     * @param string $token
     * @param string $password
     * @return User
     * @throws CreateException
     */
    public function resetPassword(string $token, string $password): User
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $token_obj = PasswordReset::query()
                ->where('token', $token)
                ->first();

            $user = $token_obj->user;
            $user->password = Hash::make($password);
            $user->save();
            $user->refresh();

            $token_obj->delete();

            DB::connection()->getPdo()->commit();
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();

            throw new CreateException($e->getMessage());
        }

        return $user;
    }
}

