<?php

namespace App\Exceptions;

use Exception;

class Redirectingexception extends Exception
{
    /**
     * Create a new exception instance.
     *
     * @param string $message
     * @param int $code
     */
    public function __construct($message = "Demo mode is active. Data changes are not allowed.", $code = 0)
    {
        parent::__construct($message, $code);
    }

    /**
     * Optionally, you can define a custom method for logging or further handling the exception.
     *
     * @return void
     */
    public function report()
    {
        // You can log the exception here or perform any other action
        // For example, logging to a specific channel or notifying someone
    }

    /**
     * Optionally, customize the rendering of the exception (for API responses, etc.).
     *
     * @return mixed
     */
    public function render($request)
    {
        // Customize the exception's rendering if needed, e.g. return a JSON response
        return response()->json(['error' => $this->getMessage()], 403); // Forbidden error
    }
}
