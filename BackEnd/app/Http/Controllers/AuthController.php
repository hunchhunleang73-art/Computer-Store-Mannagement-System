<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // =====================================================
    // REGISTER
    // =====================================================

    public function register(Request $request)
    {
        try {

            $validated = Validator::make($request->all(), [

                'name' => [
                    'required',
                    'string',
                    'min:3',
                    'max:255'
                ],

                'email' => [
                    'required',
                    'email',
                    'max:255',
                    'unique:users,email'
                ],

                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed'
                ],

            ]);

            // Validation error
            if ($validated->fails()) {

                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed.',
                    'errors' => $validated->errors()
                ], 422);
            }

            // Get validated data
            $data = $validated->validated();

            // Hash password
            $data['password'] = Hash::make(
                $data['password']
            );

            /*
            |--------------------------------------------------------------------------
            | IMPORTANT
            |--------------------------------------------------------------------------
            | Public registration can ONLY create cashier.
            | User cannot send role=admin from Vue/Postman.
            */

            $data['role'] = 'cashier';

            // Create user
            $user = User::create($data);

            // =====================================================
            // ACTIVITY LOG - REGISTER
            // =====================================================

            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'REGISTER',
                'module' => 'AUTH',
                'description' => 'Registered new cashier account: ' . $user->name,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'old_values' => null,
                'new_values' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ]);

            return response()->json([

                'status' => true,

                'message' => 'Register Successfully',

                'data' => [

                    'id' => $user->id,

                    'name' => $user->name,

                    'email' => $user->email,

                    'role' => $user->role,

                ]

            ], 201);

        } catch (Exception $e) {

            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ], 500);
        }
    }


    // =====================================================
    // LOGIN
    // =====================================================

    public function login(Request $request)
    {
        try {

            $validated = Validator::make(
                $request->all(),
                [

                    'email' => [
                        'required',
                        'email'
                    ],

                    'password' => [
                        'required',
                        'string'
                    ]

                ]
            );

            if ($validated->fails()) {

                return response()->json([

                    'status' => false,

                    'message' => 'Validation failed.',

                    'errors' => $validated->errors()

                ], 422);
            }


            // =====================================================
            // CHECK LOGIN
            // =====================================================

            if (!Auth::attempt(
                $request->only(
                    'email',
                    'password'
                )
            )) {

                return response()->json([

                    'status' => false,

                    'message' => 'Invalid email or password.'

                ], 401);
            }


            // Get authenticated user
            $user = Auth::user();


            // =====================================================
            // CREATE SANCTUM TOKEN
            // =====================================================

            $token = $user
                ->createToken('api_token')
                ->plainTextToken;


            // =====================================================
            // ACTIVITY LOG - LOGIN
            // =====================================================

            ActivityLog::log(
                'LOGIN',
                'AUTH',
                'User logged in: ' . $user->name
            );


            return response()->json([

                'status' => true,

                'message' => 'Login Successfully',

                'data' => [

                    'user' => $user,

                    'token' => $token,

                    'role' => $user->role

                ]

            ], 200);

        } catch (Exception $e) {

            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ], 500);
        }
    }


    // =====================================================
    // LOGOUT
    // =====================================================

    public function logout(Request $request)
    {
        try {

            $user = $request->user();

            if ($user) {

                // =====================================================
                // ACTIVITY LOG - LOGOUT
                // =====================================================

                ActivityLog::log(
                    'LOGOUT',
                    'AUTH',
                    'User logged out: ' . $user->name
                );


                // =====================================================
                // DELETE CURRENT TOKEN
                // =====================================================

                $token = $user->currentAccessToken();

                if ($token) {

                    $token->delete();
                }
            }

            return response()->json([

                'status' => true,

                'message' => 'Logout Successfully'

            ], 200);

        } catch (Exception $e) {

            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ], 500);
        }
    }
}