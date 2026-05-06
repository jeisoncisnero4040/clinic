<?php

namespace App\Commands;
use App\Dtos\CreateProceduresDto;
use App\Models\UserRequesting;
use App\Requests\UserRequest;

class ProceduresCommand
{
    public function __construct(
        private string $name,
        private int $duration,
        private bool $whatsappReminder,
        private ?int $id,
        private bool $sumable,
        private bool $replicable,
        private int $programId = 1

    ) {}
    public static function fromDto(CreateProceduresDto $createProceduresDto): self
    {
        return new self(
            name: $createProceduresDto->getName(),
            duration: $createProceduresDto->getDuraction(),
            whatsappReminder: $createProceduresDto->getWhatsappReminder(),
            id: null,
            sumable: $createProceduresDto->getSumable(),
            replicable: $createProceduresDto->getReplicable(),
        );
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getDuration(): int
    {
        return $this->duration;
    }
    public function getWhatsappReminder(): bool
    {
        return $this->whatsappReminder;
    }
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getSumable(): bool
    {
        return $this->sumable;
    }
    public function getReplicable(): bool
    {
        return $this->replicable;
    }
    public function getProgramId(): int
    {
        return $this->programId;
    }
    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function msmAudit(UserRequesting $userRequesting,int $id): string
    {
        $user=$userRequesting->getUsername();
        return "El usuario {$user} creo el procedimiento {$this->name} con id {$id} en la fecha ".date('Y-m-d H:i:s');
    }
}