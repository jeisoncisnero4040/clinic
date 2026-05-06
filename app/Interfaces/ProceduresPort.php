<?php

namespace App\Interfaces;

use App\Commands\ProceduresCommand;
use App\Dtos\GetProceduresDto;

interface ProceduresPort
{
    public function create(ProceduresCommand $item): int;
    public function get(GetProceduresDto $dto): array;
}