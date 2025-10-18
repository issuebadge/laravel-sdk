<?php

namespace IssueBadge\Laravel\DTO;

class User
{
    public readonly int $id;
    public readonly string $name;
    public readonly string $email;

    public function __construct(array $data)
    {
        $this->id = $data['id'];
        $this->name = $data['name'];
        $this->email = $data['email'];
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
        ];
    }
}