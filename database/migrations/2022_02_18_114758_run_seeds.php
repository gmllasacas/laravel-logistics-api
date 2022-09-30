<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;

class RunSeeds extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (env('APP_ENV') != 'production') {
            Artisan::call('db:seed', [
                '--class' => 'TestUserSeed',
                '--force' => true
            ]);
        }

        Artisan::call('db:seed', [
            '--class' => 'SpeedServicesSeed',
            '--force' => true
        ]);

        if (env('APP_ENV') != 'production') {
            Artisan::call('db:seed', [
                '--class' => 'AccountSeed',
                '--force' => true
            ]);
        }

        Artisan::call('db:seed', [
            '--class' => 'CountrySeed',
            '--force' => true
        ]);

        Artisan::call('db:seed', [
            '--class' => 'StateSeed',
            '--force' => true
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
