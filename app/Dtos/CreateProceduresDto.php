<?php

namespace App\Dtos;

use App\Exceptions\CustomExceptions\BadRequestException;

class CreateProceduresDto
{
    private string $name;
    private int $duraction;
    private bool $whatsapp_reminder;
    private bool $sumable;
    private bool $replicable;

    public function __construct(
        string $name,
        int $duraction,
        bool $whatsapp_reminder,
        bool $sumable,
        bool $replicable
    ) {
        $this->name = $name;
        $this->duraction = $duraction;
        $this->whatsapp_reminder = $whatsapp_reminder;
        $this->sumable = $sumable;
        $this->replicable = $replicable;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['nombre'] ?? throw new BadRequestException('El campo nombre es requerido'),
            duraction: $data['duraccion'] ?? throw new BadRequestException('El campo duraccion es requerido'),
            whatsapp_reminder: (bool) ($data['recordatorio_whatsapp'] ?? throw new BadRequestException('El campo recordatorio_whatsapp es requerido')),
            sumable:(bool) ($data['sumable'] ?? throw new BadRequestException('El campo sumable es requerido')),
            replicable: (bool) ($data['replicable'] ?? throw new BadRequestException('El campo replicable es requerido'))
        );
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getDuraction(): int
    {
        return $this->duraction;    
    }
    public function getWhatsappReminder(): bool
    {
        return $this->whatsapp_reminder;
    }
    public function getSumable(): bool
    {        return $this->sumable;
    }
    public function getReplicable(): bool
    {        return $this->replicable;
    }
}