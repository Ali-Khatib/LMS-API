<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use OpenApi\Spec as OAS;

class HealthController extends Controller
{
    #[OAS\Operation\Get(
        path: '/api/health',
        summary: 'Check API health',
        tags: ['Health'],
        responses: [
            new OAS\Response(
                response: 200,
                description: 'API is running successfully'
            ),
        ]
    )]
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
        ]);
    }
}
