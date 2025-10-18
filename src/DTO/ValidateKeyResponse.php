<?php

namespace IssueBadge\Laravel\DTO;

class ValidateKeyResponse
{
    public readonly bool $success;
    public readonly string $message;
    public readonly ?User $user;
    public readonly ?TokenInfo $tokenInfo;

    public function __construct(array $data)
    {
        $this->success = $data['success'];
        $this->message = $data['message'];
        $this->user = isset($data['user']) ? new User($data['user']) : null;
        $this->tokenInfo = isset($data['token_info']) ? new TokenInfo($data['token_info']) : null;
    }

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'message' => $this->message,
            'user' => $this->user?->toArray(),
            'token_info' => $this->tokenInfo?->toArray(),
        ];
    }
}