<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Twilio\Rest\Client;

class SendSms implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $data = $this->data;

            $sid = config('app.twilio_sid');
            $token = config('app.twilio_token');
            $from = config('app.twilio_from_number');
            $twilio = new Client($sid, $token);

            $twilio->messages->create($data['to'], [
                'from' => $from,
                'body' => $data['text']
            ]);

            Log::debug('SMS to '.$data['to'].' with text "'.$data['text'].'" was sent.');
        } catch (\Exception $e) {
            Log::debug('Sending SMS Error: ' . PHP_EOL . $e->getMessage());
        }
    }
}
