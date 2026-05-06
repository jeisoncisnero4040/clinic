<?php

namespace App\Kafka\Strategies;

use App\Kafka\Contracts\EventHandlerStrategy;
use App\Services\CitasService;
use App\Services\ObservaCitasService;
use App\Services\WhatsappService;


class AppoCreateEvent implements EventHandlerStrategy
{
    private CitasService $citasService;
    private ObservaCitasService $observaCitasService;
    private WhatsappService $whatsappService;

    public function __construct(
        CitasService $citasService,
        ObservaCitasService $observaCitasService,
        WhatsappService $whatsappService
    ) {
        $this->citasService = $citasService;
        $this->observaCitasService = $observaCitasService;
        $this->whatsappService = $whatsappService;
    }

    public function supports(string $event): bool
    {
        return $event === 'APPO_CREATE_EVENT';
    }

    public function handle(array $payload): void
    {
    
    }
}