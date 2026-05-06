<?php
namespace App\Exceptions\CustomExceptions;

use Exception;

class BadRequestException extends Exception{
    private int $status;

    public function __construct(string $message, int $status=400)
    {
        parent::__construct($message);
        $this->status = $status;
    }
    public function getStatus(): int
    {   
        return $this->status;
    }
}
