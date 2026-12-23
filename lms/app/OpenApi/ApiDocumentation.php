<?php

namespace App\OpenApi;

use OpenApi\Spec as OAS;

#[OAS\Info(
    title: 'Learning Management System API',
    version: '1.0.0',
    description: 'REST API for managing courses, lessons, enrollments and learning progress.'
)]
#[OAS\Server(
    url: '/',
    description: 'LMS API Server'
)]

#[OAS\Security\Scheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    description: 'Enter your Sanctum access token'
)]

#[OAS\Schema(
    schema: 'AuthResponse',
    type: 'object',
    properties: [
        new OAS\Property(property: 'user', schema: new OAS\Schema(type: 'object')),
        new OAS\Property(property: 'token', schema: new OAS\Schema(type: 'string')),
        new OAS\Property(property: 'refresh_token', schema: new OAS\Schema(type: 'string')),
    ]
)]
class ApiDocumentation {}
