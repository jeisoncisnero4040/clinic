<?php

namespace App\Interfaces;

use App\Commands\ObservaCitasTemplatesCommand;
use App\Dtos\GetObservaCitasTemplatesDto;

interface ObservaCitasTemplatesPort
{
    public function create(ObservaCitasTemplatesCommand $item): int;
    public function get(GetObservaCitasTemplatesDto $dto): array;

}