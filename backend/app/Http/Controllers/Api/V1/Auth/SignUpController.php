<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\SignUpRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SignUpController extends Controller
{
    public function __invoke(SignUpRequest $request)
    {
        $validated = $request->validated();

        $result = DB::transaction(function () use ($validated, $request) {
            $customerRole = Role::where('name', 'customer')->first();

            if (! $customerRole) {
                throw ValidationException::withMessages([
                    'role' => ['Customer role is not configured.'],
                ]);
            }

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);

            $user->roles()->attach($customerRole->id);

            $device = substr(
                $request->userAgent() ?? 'Unknown_device',
                0,
                255
            );

            return [
                'access_token' => $user->createToken($device)->plainTextToken,
            ];
        });

        return response()->json([
            'message' => 'user created successfully',
            'access_token' => $result['access_token'],
        ], 201);
    }
}
