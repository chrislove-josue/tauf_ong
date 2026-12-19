<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * Use the branded error page for real 500s in production too.
     *
     * Laravel only uses errors::500 for HttpException instances. Other
     * exceptions are rendered by Symfony's generic error page, so we render
     * our own view instead (debug mode is left untouched on purpose).
     */
    protected function renderExceptionContent(Throwable $e)
    {
        if (! config('app.debug') && ! $this->isHttpException($e)) {
            try {
                return view('errors.500', ['exception' => $e])->render();
            } catch (Throwable $renderFailure) {
                report($renderFailure);
            }
        }

        return parent::renderExceptionContent($e);
    }
}
