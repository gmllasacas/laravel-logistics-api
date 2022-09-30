<?php

namespace App\Jobs;

use App\Classes\PricingService;
use App\Models\Delivery;
use App\Models\FSADriverPay;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class FSADriverPayProcess implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $delivery;
    protected $pay;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Delivery $delivery, FSADriverPay $pay)
    {
        $this->onQueue('process_pricing_service');

        $this->delivery = $delivery;
        $this->pay = $pay;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $pricing_service = new PricingService($this->delivery);
        $pricing_service->getDriverPayByFsa($this->pay);
    }
}
