<?php

namespace App\Dtos;

use InvalidArgumentException;

class GetProceduresDto
{
    private ?int $id;
    private ?string $name;
    public function __construct(
        ?int $id,
        ?string $name = null
    ) {
        $this->id = $id;
        $this->name = $name;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'] ?? null
        );
    }
    public static function fromId(int $id): self
    {
        return new self(
            id: $id,
            name: null
        );
    }
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getName(): ?string
    {
        return $this->name;
    }
}