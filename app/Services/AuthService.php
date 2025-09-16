<?php

namespace App\Services;

use App\Contracts\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

/**
 * Class AuthService
 * 
 * Handles all authentication-related business logic.
 * Following Single Responsibility Principle and Dependency Inversion Principle.
 */
class AuthService
{
    /**
     * @var UserRepositoryInterface
     */
    private UserRepositoryInterface $userRepository;

    /**
     * AuthService constructor.
     *
     * @param UserRepositoryInterface $userRepository
     */
    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Register a new user
     *
     * @param array $data
     * @return array
     * @throws ValidationException
     */
    public function register(array $data): array
    {
        $this->validateRegistrationData($data);

        $user = $this->userRepository->create($data);
        $token = JWTAuth::fromUser($user);

        return [
            'success' => true,
            'message' => 'User registered successfully',
            'user' => $user,
            'token' => $token
        ];
    }

    /**
     * Authenticate user and generate JWT token
     *
     * @param array $credentials
     * @return array
     * @throws ValidationException
     */
    public function login(array $credentials): array
    {
        $this->validateLoginData($credentials);

        try {
            if (!$token = JWTAuth::attempt($credentials)) {
                return [
                    'success' => false,
                    'message' => 'Invalid credentials'
                ];
            }
        } catch (JWTException $e) {
            return [
                'success' => false,
                'message' => 'Could not create token'
            ];
        }

        $user = auth()->user();

        return [
            'success' => true,
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token
        ];
    }

    /**
     * Get authenticated user profile
     *
     * @return array
     */
    public function getProfile(): array
    {
        return [
            'success' => true,
            'user' => auth()->user()
        ];
    }

    /**
     * Logout user and invalidate token
     *
     * @return array
     */
    public function logout(): array
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
            return [
                'success' => true,
                'message' => 'Successfully logged out'
            ];
        } catch (JWTException $e) {
            return [
                'success' => false,
                'message' => 'Failed to logout, please try again'
            ];
        }
    }

    /**
     * Refresh JWT token
     *
     * @return array
     */
    public function refresh(): array
    {
        try {
            $token = JWTAuth::refresh(JWTAuth::getToken());
            return [
                'success' => true,
                'token' => $token
            ];
        } catch (JWTException $e) {
            return [
                'success' => false,
                'message' => 'Token cannot be refreshed'
            ];
        }
    }

    /**
     * Validate registration data
     *
     * @param array $data
     * @throws ValidationException
     */
    private function validateRegistrationData(array $data): void
    {
        $validator = Validator::make($data, [
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'image' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }

    /**
     * Validate login data
     *
     * @param array $data
     * @throws ValidationException
     */
    private function validateLoginData(array $data): void
    {
        $validator = Validator::make($data, [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }
}