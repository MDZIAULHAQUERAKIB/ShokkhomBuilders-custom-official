<?php

namespace Tangibledesign\MyHome\Integrations\TangibleWp;

use RuntimeException;
use Throwable;

class TangibleWpClientException extends RuntimeException
{
    /**
     * @var bool
     */
    private $connectionInvalid;

    public function __construct(string $message = '', int $code = 0, ?Throwable $previous = null, bool $connectionInvalid = false)
    {
        parent::__construct($message, $code, $previous);

        $this->connectionInvalid = $connectionInvalid;
    }

    public function connectionInvalid(): bool
    {
        return $this->connectionInvalid;
    }
}
