<?php

namespace App\OpenApi;

use OpenApi\Spec as OAS;

#[OAS\Schema(
    component: 'Course',
    type: 'object',
    required: ['id', 'trainer_id', 'title', 'description'],
    properties: [
        new OAS\Property(property: 'id', schema: new OAS\Schema(type: 'integer')),
        new OAS\Property(property: 'trainer_id', schema: new OAS\Schema(type: 'integer')),
        new OAS\Property(property: 'title', schema: new OAS\Schema(type: 'string')),
        new OAS\Property(property: 'description', schema: new OAS\Schema(type: 'string')),
        new OAS\Property(
            property: 'lessons',
            schema: new OAS\Schema(
                type: 'array',
                items: new OAS\Schema(ref: '#/components/schemas/Lesson')
            )
        ),
        new OAS\Property(
            property: 'trainer',
            schema: new OAS\Schema(
                type: 'object',
                properties: [
                    new OAS\Property(property: 'id', schema: new OAS\Schema(type: 'integer')),
                    new OAS\Property(property: 'name', schema: new OAS\Schema(type: 'string')),
                ]
            )
        ),
    ]
)]
class CourseSchema {}
