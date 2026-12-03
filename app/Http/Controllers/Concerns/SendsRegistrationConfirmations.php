<?php

namespace App\Http\Controllers\Concerns;

use App\Mail\RegistrationConfirmation;
use Illuminate\Support\Facades\Mail;
use Throwable;

trait SendsRegistrationConfirmations
{
    /**
     * @param  array<string, string>  $details
     */
    protected function sendRegistrationConfirmation(
        string $email,
        string $recipientName,
        string $program,
        array $details,
    ): bool {
        try {
            Mail::to($email)->send(new RegistrationConfirmation($recipientName, $program, $details));

            return true;
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }
}
