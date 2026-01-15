<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Employee;
use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    /**
     * Employee login by employee_id + station_id + password
     */
    public function employee_login(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'integer', Rule::exists('employees', 'id')],
            'password'    => ['required', 'string'],
            'station_id'  => ['required', 'integer', Rule::exists('stations', 'id')],
        ]);

        $employee = Employee::with('user', 'station')
            ->where('id', $validated['employee_id'])
            ->where('station_id', $validated['station_id'])
            ->first();

        if (! $employee || ! $employee->user) {
            return response()->json([
                'message' => 'Employee not found for given station.',
            ], 404);
        }

        // role 0 - employee
        if ($employee->user->role !== 0) {
            return response()->json([
                'message' => 'User is not an employee.',
            ], 403);
        }

        if (! Hash::check($validated['password'], $employee->user->password)) {
            return response()->json([
                'message' => 'Invalid credentials.',
            ], 401);
        }

        // create API token (Sanctum)
        $token = $employee->user->createToken('employee_token')->plainTextToken;

        return response()->json([
            'message'  => 'Logged in successfully.',
            'token'    => $token,
            'token_type' => 'Bearer',
            'user'     => $employee->user,
            'station'  => $employee->station,
        ]);
    }

    /**
     * Employee register
     */
    public function employee_register(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'   => ['required', 'string', 'min:8', 'confirmed'],
            'station_id' => ['required', 'integer', Rule::exists('stations', 'id')],
        ]);

        // create user with role = 0 (employee)
        $user = User::create([
            'name' => $validated['first_name'],
            'lastName'  => $validated['last_name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'role'       => 0,
        ]);

        // create employee record (bind user with station)
        $employee = Employee::create([
            'user_id'    => $user->id,
            'station_id' => $validated['station_id'],
        ]);

        $token = $user->createToken('employee_token')->plainTextToken;

        return response()->json([
            'message'   => 'Employee registered successfully.',
            'token'     => $token,
            'token_type'=> 'Bearer',
            'user'      => $user,
            'employee'  => $employee,
        ], 201);
    }

    /**
     * Franchisee login (role = 1) by email + password
     */
    public function franchisee_login(Request $request)
    {
        $validated = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || $user->role !== 1) {
            return response()->json([
                'message' => 'Franchisee not found.',
            ], 404);
        }

        if (! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials.',
            ], 401);
        }

        $token = $user->createToken('franchisee_token')->plainTextToken;

        return response()->json([
            'message'    => 'Logged in successfully.',
            'token'      => $token,
            'token_type' => 'Bearer',
            'user'       => $user,
            'stations'   => $user->stations ?? [],
        ]);
    }

    /**
     * Franchisee register (role = 1)
     */
    public function franchisee_register(Request $request)
    {
        $validated = $request->validate([
            'first_name'  => ['required', 'string', 'max:255'],
            'last_name'   => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'    => ['required', 'string', 'min:8', 'confirmed'],
            'station_ids' => ['required', 'array', 'min:1'],
            'station_ids.*' => ['integer', Rule::exists('stations', 'id')],
        ]);

        $user = User::create([
            'name' => $validated['first_name'],
            'lastName'  => $validated['last_name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'role'       => 1,
        ]);

        $user->stations()->sync($validated['station_ids']);

        $token = $user->createToken('franchisee_token')->plainTextToken;

        return response()->json([
            'message'    => 'Franchisee registered successfully.',
            'token'      => $token,
            'token_type' => 'Bearer',
            'user'       => $user,
            'stations'   => $user->stations,
        ], 201);
    }

    /**
     * Franchisor login (role = 2) by email + password
     */
    public function franchisor_login(Request $request)
    {
        $validated = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || $user->role !== 2) {
            return response()->json([
                'message' => 'Franchisor not found.',
            ], 404);
        }

        if (! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials.',
            ], 401);
        }

        $token = $user->createToken('franchisor_token')->plainTextToken;

        return response()->json([
            'message'    => 'Logged in successfully.',
            'token'      => $token,
            'token_type' => 'Bearer',
            'user'       => $user,
        ]);
    }


    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }
}
