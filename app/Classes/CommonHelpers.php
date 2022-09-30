<?php

namespace App\Classes;

use App\Jobs\SendEmail;
use App\Jobs\SendSms;
use Illuminate\Support\Facades\Log;
use SendGrid\Mail\Mail;

/**
 * Class CommonHelpers
 */
class CommonHelpers
{
    /**
     * Sending SMS in the background queue
     *
     * @param string $to
     * @param string $text
     * @return string
     */
    public static function sendSMS(string $to, string $text)
    {
        try {
            $data = [
                'to' => $to,
                'text' => $text,
            ];

            $sms = SendSms::dispatch($data);
        } catch (Exception $e) {
            Log::debug('Send SMS Error: ' . PHP_EOL . $e->getMessage());
        }
    }

    /**
     * Sending Email with Sendgrid API in the background queue
     *
     * @param Mail $email
     * @return string
     * @throws \SendGrid\Mail\TypeException
     */
    public static function sendEmail(Mail $email)
    {
        try {
            Log::debug('Sending email...' . PHP_EOL);

            $email->setFrom(config('mail.from.address'), config('mail.from.name'));

            SendEmail::dispatch($email);
        } catch (Exception $e) {
            Log::debug('Send Email Error: ' . PHP_EOL . $e->getMessage());
        }
    }
}
