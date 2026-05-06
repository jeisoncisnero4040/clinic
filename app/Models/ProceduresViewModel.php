<?php

namespace App\Models;

class ProceduresViewModel{
    private string $name;
    private int $duration;
    private bool $whatsappReminder;
    private bool $sumable;
    private bool $replicable;
    private int $id;
    public function __construct(
        string $name,
        int $duration,
        bool $whatsappReminder,
        bool $sumable,
        bool $replicable,
        int $id = 0
    ) {
        $this->name = $name;
        $this->duration = $duration;
        $this->whatsappReminder = $whatsappReminder;
        $this->sumable = $sumable;
        $this->replicable = $replicable;
        $this->id = $id;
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
    public function getSumable(): bool
    {        return $this->sumable;
    }
    public function getReplicable(): bool
    {        return $this->replicable;
    }
    public function getId(): int
    {
        return $this->id;
    }
}