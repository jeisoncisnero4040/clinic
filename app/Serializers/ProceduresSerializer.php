<?php

namespace App\Serializers;

use App\Commands\ProceduresCommand;
use App\Models\ProceduresViewModel;

class ProceduresSerializer
{
    public static function toPersistenceArray(ProceduresCommand $command): array
    {
        return [
            'nombre' => $command->getName(),
            'duraccion' => $command->getDuration(),
            'recordatorio_whatsapp' => $command->getWhatsappReminder(),
            'sumable' => $command->getSumable(),
            'replicable' => $command->getReplicable(),
            'id_programa' => $command->getProgramId(),
        ];
    }

    public static function fromArray(array $data): ProceduresCommand
    {
        return new ProceduresCommand(
            name: $data['nombre'] ?? '',
            duration: $data['duraccion'] ?? 0,
            whatsappReminder: (bool) ($data['recordatorio_whatsapp'] ?? false),
            id: $data['id'] ?? null,
            sumable: (bool) ($data['sumable'] ?? false),
            replicable: (bool) ($data['replicable'] ?? false),
            programId: $data['id_programa'] ?? 1
        );
    }

    public static function fromArrayToViewModel(array $data): ProceduresViewModel
    {
        return new ProceduresViewModel(
            name: $data['nombre'] ?? '',
            duration: $data['duraccion'] ?? 0,
            whatsappReminder: (bool) ($data['recordatorio_whatsapp'] ?? false),
            sumable: (bool) ($data['sumable'] ?? false),
            replicable: (bool) ($data['replicable'] ?? false),
            id: $data['id'] ?? 0
        );
    }


    public static function serialize(ProceduresViewModel $model): array
    {
        return [
            'nombre' => $model->getName(),
            'duraccion' => $model->getDuration(),
            'recordatorio_whatsapp' => $model->getWhatsappReminder()?'1':'0',
            'sumable' => $model->getSumable()?'1':'0',
            'replicable' => $model->getReplicable()?'1':'0',
            'id' => $model->getId(),
        ];
    }
}