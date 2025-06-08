<?php

declare(strict_types=1);

namespace App\GraphQL\Types;

use App\Models\Category;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Type as GraphQLType;

class CategoryType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Category',
        'description' => 'A category for newsitems',
        'model' => Category::class,
    ];

    public function fields(): array
    {
        return [
            'id' => [
                'type' => Type::nonNull(Type::id()),
                'description' => 'The id of the category',
            ],
            'title' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The title of the category',
            ],
            'weight' => [
                'type' => Type::nonNull(Type::int()),
                'description' => 'The weight of the category to determine the order in the newsleter',
            ],
            'newsitems' => [
                'type' => Type::listOf(GraphQL::type('Newsitem')),
                'description' => 'The newsitems that belong to the category',
            ],
        ];
    }
}
