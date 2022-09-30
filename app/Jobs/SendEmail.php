<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use SendGrid\Mail\Mail;

class SendEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $email;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Mail $email)
    {
        $this->email = $email;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $sendgrid = new \SendGrid(config('app.sendgrid_api_key'));
        $response = $sendgrid->send($this->email);

        if ($response->statusCode() == 202) {
            Log::debug('Email was sent successfully' . PHP_EOL);
        } else {
            Log::debug('Email error ' . $response->statusCode() .': ' . $response->body() . PHP_EOL);
        }
    }
}
