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

class FinalCustomerChargeProcess implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $delivery;
    protected $input;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Delivery $delivery, array $input)
    {
        $this->onQueue('process_pricing_service');

        $this->delivery = $delivery;
        $this->input = $input;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $pricing_service = new PricingService($this->delivery);
        $pricing_service->finalCustomerCharge($this->input);
    }
}
