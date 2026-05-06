<?php

namespace App\Dtos;

use InvalidArgumentException;

class GetObservaCitasTemplatesDto
{
    private ?int $id;
    private ?string $name;

    public function __construct(
       ?int $id=null,
       ?string $name = null
    ) {
        $this->id = $id;
        $this->name = $name;
    }

    public static function fromArray(array $data): self
    {
        return new self($data['id'] ?? null, $data['name'] ?? null);
    }
    public static function fromId(int $id): self
    {
        return new self($id);
    }
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getName(): ?string
    {
        return $this->name;
    }
    public function isById(): bool
    {
        return $this->id !== null;
    }
}