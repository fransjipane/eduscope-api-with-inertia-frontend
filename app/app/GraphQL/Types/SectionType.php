<?php

declare(strict_types=1);

namespace App\GraphQL\Types;

use App\Models\Section;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class SectionType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Section',
        'description' => 'A section of a newsitem',
        'model' => Section::class,
    ];

    public function fields(): array
    {
        return [
            'id' => [
                'type' => Type::nonNull(Type::id()),
                'description' => 'The id of the section',
            ],
            'order' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The order of the section to be displayed',
            ],
            'text' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The text content of the section',
            ],
        ];
    }
}
