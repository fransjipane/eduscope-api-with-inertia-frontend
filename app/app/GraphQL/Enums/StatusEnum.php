<?php

declare(strict_types=1);

namespace App\GraphQL\Enums;

use Rebing\GraphQL\Support\EnumType;

class StatusEnum extends EnumType
{
    protected $attributes = [
        'name' => 'StatusEnum',
        'description' => 'The status of the newsitem',
        'values' => [
            'SENT' => 'sent',
            'DECLINED' => 'declined',
            'DRAFT' => 'draft',
            'READY' => 'ready',
        ],
    ];
}
