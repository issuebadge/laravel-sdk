<?php

namespace IssueBadge\Laravel\DTO;

use Illuminate\Support\Collection;

class BadgesResponse
{
    public readonly bool $success;
    public readonly string $message;
    public readonly Collection $data;

    public function __construct(array $data)
    {
        $this->success = $data['success'];
        $this->message = $data['message'];
        $this->data = collect($data['data'])->map(fn($badge) => new Badge($badge));
    }

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'message' => $this->message,
            'data' => $this->data->map(fn($badge) => $badge->toArray())->toArray(),
        ];
    }

    public function badges(): Collection
    {
        return $this->data;
    }
}