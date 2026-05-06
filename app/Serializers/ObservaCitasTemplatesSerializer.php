<?php

namespace App\Serializers;

use App\Commands\ObservaCitasTemplatesCommand;
use App\Models\ObservaCitasTemplatesViewModel;

class ObservaCitasTemplatesSerializer
{
    public static function toPersistenceArray(ObservaCitasTemplatesCommand $command): array
    {
        return [
            'nombre' => $command->getName(),
            'contenido' => $command->getContent(),
        ];
    }

    public static function fromArray(array $data): ObservaCitasTemplatesCommand
    {
        return new ObservaCitasTemplatesCommand(
            content:$data['contenido'] ?? '',
            name:$data['nombre'] ?? '',   
            id:$data['id'] ?? null
        );
    }

    public static function fromArrayToViewModel(array $data): ObservaCitasTemplatesViewModel
    {
        return new ObservaCitasTemplatesViewModel(
            id: $data['id'],
            content: $data['contenido'],
            name: $data['nombre']
        );
    }

    public static function serialize(ObservaCitasTemplatesViewModel $model): array
    {
        return [
            'id' => $model->getId(),
            'nombre' => $model->getName(),
            'contenido' => $model->getContent(),
        ];
    }
}