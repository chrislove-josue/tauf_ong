<?php

namespace App\Http\Controllers\Concerns;

use App\Mail\RegistrationConfirmation;
use Illuminate\Support\Facades\Mail;
use Throwable;

trait SendsRegistrationConfirmations
{
    /**
     * @param  array<string, string|null>  $details
     */
    protected function sendRegistrationConfirmation(
        string $email,
        string $recipientName,
        string $program,
        array $details,
    ): bool {
        $details = array_filter($details, fn ($value) => filled($value));

        try {
            Mail::to($email)
                ->cc(tauf_setting('contact_recipient_email', config('mail.from.address')))
                ->send(new RegistrationConfirmation($recipientName, $program, $details));

            return true;
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }
}
