<?php

namespace App\Jobs;

use App\Classes\CommonHelpers;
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

class PrintLabels implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $delivery;
    protected $user;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Delivery $delivery, User $user)
    {
        $this->onQueue('deliveries');

        $this->delivery = $delivery;
        $this->user = $user;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $delivery_repository = new DeliveryRepository();
            $labels = $delivery_repository->getPackageLabels($this->delivery->id);

            $oMerger = PDFMerger::init();

            foreach ($labels as $label) {
                $oMerger->addString(file_get_contents($label->label_url));
            }

            $oMerger->merge();

            $email = new Mail();
            $email->setSubject("Labels to Print");
            $email->addTo($this->user->email, $this->user->full_name);
            $email->setTemplateId('d-3185e55d96a64267aa7e074881f13d01');
            $email->addDynamicTemplateDatas([
                'firstName' => $this->user->full_name,
                'delivery_id' => $this->delivery->delivery_id,
            ]);
            $file_encoded = base64_encode($oMerger->output());
            $email->addAttachment(
                $file_encoded,
                "application/pdf",
                "labels_{$this->delivery->delivery_id}.pdf",
                "attachment"
            );

            Log::debug('Labels PDF merged successfully.');

            CommonHelpers::sendEmail($email);
        } catch (\Exception $e) {
            Log::debug('Labels PDF merging error: ' . PHP_EOL . $e->getMessage());
        }
    }
}
