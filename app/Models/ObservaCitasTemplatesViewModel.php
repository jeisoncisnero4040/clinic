<?php

namespace App\Models;

class ObservaCitasTemplatesViewModel{
    private int $id;
    private string $content;
    private string $name;

    public function __construct(int $id, string $content, string $name)
    {
        $this->id = $id;
        $this->content = $content;
        $this->name = $name;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getName(): string
    {
        return $this->name;
    }
}