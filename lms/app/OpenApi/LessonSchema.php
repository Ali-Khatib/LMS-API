<?php

namespace App\OpenApi;

use OpenApi\Spec as OAS;

#[OAS\Schema(
    component: 'Lesson',
    type: 'object',
    required: ['id', 'course_id', 'title', 'content'],
    properties: [
        new OAS\Property(property: 'id', schema: new OAS\Schema(type: 'integer')),
        new OAS\Property(property: 'course_id', schema: new OAS\Schema(type: 'integer')),
        new OAS\Property(property: 'title', schema: new OAS\Schema(type: 'string')),
        new OAS\Property(property: 'content', schema: new OAS\Schema(type: 'string')),
    ]
)]
class LessonSchema {}
