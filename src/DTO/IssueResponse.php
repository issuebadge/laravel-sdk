<?php

namespace IssueBadge\Laravel\DTO;

class IssueResponse
{
    public readonly bool $success;
    public readonly string $message;
    public readonly mixed $data;

    public function __construct(array $data)
    {
        $this->success = $data['success'];
        $this->message = $data['message'];
        $this->data = $data['data'] ?? null;
    }

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'message' => $this->message,
            'data' => $this->data,
        ];
    }
}