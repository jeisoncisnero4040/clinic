<?php

namespace App\Services;

use App\Services\QueueService;
use App\Dtos\CreateProceduresDto;
use App\Dtos\GetProceduresDto;
use App\Interfaces\ProceduresPort;
use App\Commands\ProceduresCommand;
use App\Exceptions\CustomExceptions\NotFoundException;
use App\Models\UserRequesting;


class ProceduresService extends BaseService
{
    private ProceduresPort $repository;
    protected QueueService $queueService;

    public function __construct(
        ProceduresPort $repository,
        QueueService $queueService
    ) {
        parent::__construct($queueService);
        $this->repository = $repository;
        $this->queueService = $queueService;
    }

    public function create(CreateProceduresDto $dto,UserRequesting $user ): array
    {
        $procedure = ProceduresCommand::fromDto($dto);
        $id = $this->repository->create($procedure);
        $this->dispatchToQueue($procedure->msmAudit($user,$id),$user);
        return $this->get(GetProceduresDto::fromId($id));
    }

    public function get(GetProceduresDto $dto): array
    {
        $procedures = $this->repository->get($dto);
        if(empty($procedures)){
            throw new NotFoundException('No se encontraron procedimientos con los criterios proporcionados.');
        }
        return $procedures;
    }
}