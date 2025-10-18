<?php

namespace IssueBadge\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \IssueBadge\Laravel\DTO\ValidateKeyResponse validateKey()
 * @method static \IssueBadge\Laravel\DTO\BadgesResponse getAllBadges()
 * @method static \IssueBadge\Laravel\DTO\IssueResponse issueBadge(array $data)
 * @method static \IssueBadge\Laravel\DTO\IssueResponse issueBadgeWithAutoKey(string $name, string $badgeId, string $email)
 * 
 * @see \IssueBadge\Laravel\Http\Client
 */
class IssueBadge extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'issuebadge';
    }
}