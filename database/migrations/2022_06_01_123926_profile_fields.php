<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProfileFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('users', 'full_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('full_name', 'first_name');
            });
        }

        if (!Schema::hasColumn('users', 'last_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('last_name')
                    ->nullable()
                    ->after('first_name');
            });
        }

        if (!Schema::hasColumn('users', 'phone_number')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('phone_number', 20)
                    ->nullable()
                    ->after('email');
            });
        }

        if (!Schema::hasColumn('users', 'preferred_uom')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('preferred_uom', 20)
                    ->default(\App\Models\User::UOM['imperial'])
                    ->after('phone_number');
            });
        }

        if (!Schema::hasColumn('users', 'preferred_currency')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('preferred_currency', 5)
                    ->default(\App\Models\Package::CURRENCY['CAD'])
                    ->after('preferred_uom');
            });
        }

        if (!Schema::hasColumn('users', 'preferred_language')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('preferred_language', 5)
                    ->default(\App\Models\User::LANGUAGE['en'])
                    ->after('preferred_currency');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('users', 'first_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('first_name', 'full_name');
            });
        }

        if (Schema::hasColumn('users', 'last_name')) {
            Schema::table('users', function($table) {
                $table->dropColumn('last_name');
            });
        }

        if (Schema::hasColumn('users', 'phone_number')) {
            Schema::table('users', function($table) {
                $table->dropColumn('phone_number');
            });
        }

        if (Schema::hasColumn('users', 'preferred_uom')) {
            Schema::table('users', function($table) {
                $table->dropColumn('preferred_uom');
            });
        }

        if (Schema::hasColumn('users', 'preferred_currency')) {
            Schema::table('users', function($table) {
                $table->dropColumn('preferred_currency');
            });
        }

        if (Schema::hasColumn('users', 'preferred_language')) {
            Schema::table('users', function($table) {
                $table->dropColumn('preferred_language');
            });
        }
    }
}
