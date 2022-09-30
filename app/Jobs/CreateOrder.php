<?php

namespace App\Jobs;

use App\Classes\CommonHelpers;
use App\Classes\FarEyeClient;
use App\Models\Delivery;
use App\Models\User;
use App\Repositories\DeliveryRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use SendGrid\Mail\Mail;
use Webklex\PDFMerger\Facades\PDFMergerFacade as PDFMerger;

class CreateOrder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $farEye;
    protected $user;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(FarEyeClient $farEye)
    {
        $this->onQueue('process_orders');

        $this->farEye = $farEye;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->farEye->createOrder();
    }
}
