<?php

namespace App\Services;

use App\Services\QueueService;
use App\Dtos\CreateObservaCitasTemplatesDto;
use App\Dtos\GetObservaCitasTemplatesDto;
use App\Commands\ObservaCitasTemplatesCommand;
use App\Exceptions\CustomExceptions\NotFoundException;
use App\Models\UserRequesting;
use App\Interfaces\ObservaCitasTemplatesPort;


class ObservaCitasTemplatesService extends BaseService
{
    private   ObservaCitasTemplatesPort $repository;
    protected QueueService $queueService;

    public function __construct(
        ObservaCitasTemplatesPort $repository,
        QueueService $queueService
    ) {
        parent::__construct($queueService);
        $this->repository = $repository;
        $this->queueService = $queueService;
    }

    public function create(CreateObservaCitasTemplatesDto $dto,UserRequesting $user ): array
    {
        $ObservaCitasTemplates = ObservaCitasTemplatesCommand::fromDto($dto);
        $ObservaCitasTemplates->validatePlaceholder();
        $id = $this->repository->create($ObservaCitasTemplates);
        $this->dispatchToQueue($ObservaCitasTemplates->msmAudit($user,$id),$user);
        return $this->get(GetObservaCitasTemplatesDto::fromId($id));
    }

    public function get(GetObservaCitasTemplatesDto $dto): array
    {
        $ObservaCitasTemplates = $this->repository->get($dto);
        if(empty($ObservaCitasTemplates)){
            throw new NotFoundException('No se encontraron registros con los criterios proporcionados.');
        }
        return $ObservaCitasTemplates;
    }
}