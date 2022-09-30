<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PODSingleImage extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('proof_of_deliveries', 'url')) {
            Schema::table('proof_of_deliveries', function (Blueprint $table) {
                $table->string('url')
                    ->nullable()
                    ->after('delivery_status_code');
            });


            $pods = \App\Models\ProofOfDelivery::all();

            foreach ($pods as $pod) {
                $urls = json_decode($pod->pod, true);

                foreach ($urls as $url) {
                    $new_pod = new \App\Models\ProofOfDelivery();
                    $new_pod->delivery_id = $pod->delivery_id;
                    $new_pod->delivery_status_code = $pod->delivery_status_code;
                    $new_pod->url = $url;
                    $new_pod->approver_name = $pod->approver_name;
                    $new_pod->created_at = $pod->created_at;
                    $new_pod->updated_at = $pod->updated_at;
                    $new_pod->save();
                }

                $pod->delete();
            }

            if (Schema::hasColumn('proof_of_deliveries', 'pod')) {
                Schema::table('proof_of_deliveries', function ($table) {
                    $table->dropColumn('pod');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('proof_of_deliveries', 'url')) {
            Schema::table('proof_of_deliveries', function ($table) {
                $table->dropColumn('url');
            });
        }

        if (!Schema::hasColumn('proof_of_deliveries', 'pod')) {
            Schema::table('proof_of_deliveries', function (Blueprint $table) {
                $table->json('pod')
                    ->nullable()
                    ->after('delivery_status_code');
            });
        }
    }
}
