<?php

namespace App\Commands;
use App\Dtos\CreateObservaCitasTemplatesDto;
use App\Exceptions\CustomExceptions\BadRequestException;
use App\Models\UserRequesting;

class ObservaCitasTemplatesCommand {
    private ?int $id;
    private string $content;
    private string $name;
    public function __construct(

        string $content,
        string $name,
        ?int $id = null
    ) {
        
        $this->content = $content;
        $this->name = $name;
        $this->id = $id;
    }
    public static function fromDto(CreateObservaCitasTemplatesDto $dto):self{
        $instance = new self($dto->getContent(), $dto->getName());
        return $instance;
    }
    public function getContent(): string
    {
        return $this->content;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function validatePlaceholder(): void
    {
        if (strpos($this->content,'{{}}') === false) {
            throw new BadRequestException("El contenido debe contener el placeholder {{}}.");
        }
    }

    public function msmAudit(UserRequesting $user,int $id):string{
        $date = date('Y-m-d H:i:s');
        $user =$user->getUsername();
        return "el usuario {$user} ha creado una plantilla de observacion de citas con el id {$id} en dia {$date}";
    }
}