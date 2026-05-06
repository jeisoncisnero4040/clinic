<?php

namespace App\Repositories;

use App\Interfaces\ObservaCitasTemplatesPort;
use App\Commands\ObservaCitasTemplatesCommand;
use App\Serializers\ObservaCitasTemplatesSerializer;
use Illuminate\Support\Facades\DB;

class ObservaCitasTemplatesRepository extends BaseRepository implements ObservaCitasTemplatesPort
{
    private string $table = ''; 

    public function create(ObservaCitasTemplatesCommand $item): int
    {
        $data = ObservaCitasTemplatesSerializer::toPersistenceArray($item);

        //$id = DB::table($this->table)->insertGetId($data);

        return 0;
    }
    public function get(GetObservaCitasTemplatesDto $dto): array{
        return [];
    }
}