<?php

namespace App\Dtos;

use InvalidArgumentException;
use App\Exceptions\CustomExceptions\BadRequestException;

class CreateObservaCitasTemplatesDto
{

    private string $content;
    private string $name;
    public function __construct(
        string $content,
        string $name
    ) {
        if (empty($content)) {
            throw new BadRequestException("el content no puede estar vacio.");
        }
        if (empty($name)) {
            throw new BadRequestException("el name no puede estar vacio.");
        }
        $this->content = $content;
        $this->name = $name;
    }

    public static function fromArray(array $data): self
    {


        return new self(
            $data['content'] ?? '',
            $data['name'] ?? ''
        );
    }
    public function getContent(): string
    {
        return $this->content;
    }
    public function getName(): string
    {
        return $this->name;
    }
}