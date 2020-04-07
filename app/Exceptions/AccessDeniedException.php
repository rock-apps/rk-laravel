<?php

namespace App\Exceptions;

use App\Helpers\Sentry;
use Exception;
use Illuminate\Support\MessageBag;
use Dingo\Api\Contract\Debug\MessageBagErrors;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AccessDeniedException extends \Dingo\Api\Exception\ResourceException
{
    /**
     * MessageBag errors.
     *
     * @var \Illuminate\Support\MessageBag
     */
    protected $errors;

    /**
     * Create a new resource exception instance.
     *
     * @param string $message
     * @param $allowed_permission
     * @param $user_permission
     * @param \Exception $previous
     * @param array $headers
     * @param int $code
     */
    public function __construct($message, $allowed_permission, $user_permission = null, Exception $previous = null, $headers = [], $code = 0)
    {
        Sentry::addContent([
            'allowed' => $allowed_permission,
            'users' => $user_permission,
        ]);

        parent::__construct($message, null, $previous, $headers, $code);
    }
}
