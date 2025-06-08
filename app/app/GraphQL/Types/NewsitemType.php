<?php

declare(strict_types=1);

namespace App\GraphQL\Types;

use App\Models\Newsitem;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Type as GraphQLType;

class NewsitemType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Newsitem',
        'description' => 'A newsitem written by a user',
        'model' => Newsitem::class,
    ];

    public function fields(): array
    {
        return [
            'id' => [
                'type' => Type::nonNull(Type::id()),
                'description' => 'The id of the newsitem',
            ],
            'title' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The text content of the section',
            ],
            'sections' => [
                'type' => Type::nonNull(Type::listOf(GraphQL::type('Section'))),
                'description' => 'The sections of the newsitem',
            ],
            'status' => [
                'type' => Type::nonNull(GraphQL::type('StatusEnum')),
                'description' => 'The status of the newsitem',
            ],
            'image_url' => [
                'type' => Type::string(),
                'description' => 'The image to be displayed on the newsitem',
            ],
            'image_alt' => [
                'type' => Type::nonNull(Type::string()),
                'description' => 'The alt text of the image',
            ],
            'admin_comment' => [
                'type' => Type::string(),
                'description' => 'The comment made by an admin',
            ],
            'created_at' => [
                'type' => Type::string(),
                'description' => 'The date and time when the newsitem was created',
            ],
            'updated_at' => [
                'type' => Type::string(),
                'description' => 'The date and time when the newsitem was updated',
            ],
        ];
    }
}
