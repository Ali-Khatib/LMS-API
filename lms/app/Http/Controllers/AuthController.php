<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RefreshTokenRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\RefreshToken;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use OpenApi\Spec as OAS;

class AuthController extends Controller
{
    #[OAS\Operation\Post(
        path: '/api/register',
        summary: 'Register a new user',
        tags: ['Authentication'],
        requestBody: new OAS\RequestBody(
            required: true,
            content: new OAS\MediaType\Json(
                required: ['name', 'email', 'password', 'password_confirmation'],
                properties: [
                    new OAS\Property(property: 'name', schema: new OAS\Schema(type: 'string')),
                    new OAS\Property(property: 'email', schema: new OAS\Schema(type: 'string', format: 'email')),
                    new OAS\Property(property: 'password', schema: new OAS\Schema(type: 'string')),
                    new OAS\Property(property: 'password_confirmation', schema: new OAS\Schema(type: 'string')),
                    new OAS\Property(property: 'role', schema: new OAS\Schema(type: 'string', enum: ['learner', 'trainer'])),
                ]
            )
        ),
        responses: [
            new OAS\Response(
                response: 201,
                description: 'User registered successfully',
                content: new OAS\MediaType\Json(ref: '#/components/schemas/AuthResponse')
            ),
            new OAS\Response(response: 422, description: 'Validation failed'),
        ]
    )]
    public function register(RegisterRequest $request)
    {
        $user = User::create($request->validated());

        $tokens = $this->issueTokens($user);

        return response()->json(['user' => $user, ...$tokens], 201);
    }

    #[OAS\Operation\Post(
        path: '/api/login',
        summary: 'Authenticate an existing user',
        tags: ['Authentication'],
        requestBody: new OAS\RequestBody(
            required: true,
            content: new OAS\MediaType\Json(
                type: 'object',
                required: ['email', 'password'],
                properties: [
                    new OAS\Property(
                        property: 'email',
                        schema: new OAS\Schema(type: 'string', format: 'email')
                    ),
                    new OAS\Property(
                        property: 'password',
                        schema: new OAS\Schema(type: 'string')
                    ),
                ]
            )
        ),
        responses: [
            new OAS\Response(
                response: 200,
                description: 'Login successful',
                content: new OAS\MediaType\Json(
                    ref: '#/components/schemas/AuthResponse'
                )
            ),
            new OAS\Response(response: 401, description: 'Invalid credentials'),
            new OAS\Response(response: 422, description: 'Validation failed'),
        ]
    )]
    public function login(LoginRequest $request)
    {

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid Credentials',
            ], 401);

        }

        $tokens = $this->issueTokens($user);

        return response()->json(['user' => $user, ...$tokens], 200);
    }

    #[OAS\Operation\Get(
        path: '/api/user',
        summary: 'Retrieve authenticated user profile',
        tags: ['Authentication'],
        security: [
            new OAS\Security\Requirement(scheme: 'bearerAuth'),
        ],
        responses: [
            new OAS\Response(response: 200, description: 'User profile retrieved'),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function user(Request $request)
    {
        return response()->json($request->user(), 200);
    }

    #[OAS\Operation\Post(
        path: '/api/logout',
        summary: 'Revoke access and refresh tokens',
        tags: ['Authentication'],
        security: [
            new OAS\Security\Requirement(scheme: 'bearerAuth'),
        ],
        responses: [
            new OAS\Response(response: 200, description: 'Logged out successfully'),
            new OAS\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function logout(Request $request)
    {
        DB::transaction(function () use ($request) {

            $accessToken = $request->user()->currentAccessToken();

            RefreshToken::where('access_token_id', $accessToken->id)
                ->delete();

            $accessToken->delete();
        });

        return response()->json([
            'message' => 'Logged out successfully',
        ], 200);
    }

    private function issueTokens(User $user, ?CarbonInterface $refreshExpiresAt = null): array
    {
        $accessToken = $user->createToken('auth_token');

        $refreshToken = Str::random(64);

        RefreshToken::create([
            'user_id' => $user->id,
            'access_token_id' => $accessToken->accessToken->id,
            'token_hash' => hash('sha256', $refreshToken),
            'expires_at' => $refreshExpiresAt ?? now()->addDays(7),
        ]);

        return [
            'token' => $accessToken->plainTextToken,
            'refresh_token' => $refreshToken,
        ];
    }

    #[OAS\Operation\Post(
        path: '/api/refresh',
        summary: 'Rotate access and refresh tokens',
        tags: ['Authentication'],
        requestBody: new OAS\RequestBody(
            required: true,
            content: new OAS\MediaType\Json(
                type: 'object',
                required: ['refresh_token'],
                properties: [
                    new OAS\Property(
                        property: 'refresh_token',
                        schema: new OAS\Schema(
                            type: 'string',
                            minLength: 64,
                            maxLength: 64
                        )
                    ),
                ]
            )
        ),
        responses: [
            new OAS\Response(
                response: 200,
                description: 'New tokens generated successfully',
                content: new OAS\MediaType\Json(
                    ref: '#/components/schemas/AuthResponse'
                )
            ),
            new OAS\Response(response: 401, description: 'Invalid or expired token'),
            new OAS\Response(response: 422, description: 'Validation failed'),
            new OAS\Response(response: 429, description: 'Too many requests'),
        ]
    )]
    public function refresh(RefreshTokenRequest $request)
    {
        return DB::transaction(function () use ($request) {

            $refreshToken = RefreshToken::where(
                'token_hash',
                hash('sha256', $request->validated()['refresh_token'])
            )->lockForUpdate()->first();

            if (! $refreshToken || $refreshToken->expires_at->isPast()) {
                return response()->json([
                    'message' => 'Invalid or expired refresh token',
                ], 401);
            }

            $user = $refreshToken->user;
            $expiresAt = $refreshToken->expires_at;
            $accessTokenId = $refreshToken->access_token_id;

            $refreshToken->delete();

            if ($accessTokenId !== null) {
                $user->tokens()->where('id', $accessTokenId)->delete();
            }

            $tokens = $this->issueTokens($user, $expiresAt);

            return response()->json(['user' => $user, ...$tokens])->header('Cache-Control', 'no-store');
        });
    }
}
