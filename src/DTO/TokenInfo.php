<?php

namespace IssueBadge\Laravel\DTO;

class TokenInfo
{
    public readonly string $name;
    public readonly string $createdAt;

    public function __construct(array $data)
    {
        $this->name = $data['name'];
        $this->createdAt = $data['created_at'];
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'created_at' => $this->createdAt,
        ];
    }
}