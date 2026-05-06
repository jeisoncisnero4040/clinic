<?php

namespace App\Repositories;

use App\Interfaces\ProceduresPort;
use App\Commands\ProceduresCommand;
use App\Serializers\ProceduresSerializer;
use Illuminate\Support\Facades\DB;

class ProceduresRepository extends BaseRepository implements ProceduresPort
{
    private string $table = ''; 

    public function create(ProceduresCommand $item): int
    {
        $data = ProceduresSerializer::toPersistenceArray($item);

        //$id = DB::table($this->table)->insertGetId($data);

        return 0;
    }
}