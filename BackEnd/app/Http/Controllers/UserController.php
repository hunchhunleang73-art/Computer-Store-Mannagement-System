<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // =====================================================
    // ACTIVITY LOG DATA
    // =====================================================

    private function userLogData(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'profile_image' => $user->profile_image,
        ];
    }


    // =====================================================
    // GET ALL USERS
    // =====================================================

    public function index()
    {
        $users = User::latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'All User Get Successfully',
            'data' => $users,
        ]);
    }


    // =====================================================
    // GET SINGLE USER
    // =====================================================

    public function show($id)
    {
        $user = User::findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'User Get Successfully',
            'data' => $user,
        ]);
    }


    // =====================================================
    // CREATE USER
    // =====================================================

    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'role' => [
                'required',
                'in:admin,cashier',
            ],

            'profile_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

        ]);


        // =================================================
        // PASSWORD
        // =================================================

        $validated['password'] =
            Hash::make(
                $validated['password']
            );


        // =================================================
        // PROFILE IMAGE
        // =================================================

        if (
            $request->hasFile('profile_image')
        ) {

            $validated['profile_image'] =
                $request
                    ->file('profile_image')
                    ->store(
                        'profile-images',
                        'public'
                    );
        }


        // =================================================
        // CREATE
        // =================================================

        $user =
            User::create($validated);


        // =================================================
        // ACTIVITY LOG - CREATE
        // =================================================

        ActivityLog::log(
            'CREATE',
            'USER',
            'Created user: ' . $user->name,
            null,
            $this->userLogData($user)
        );


        return response()->json([

            'status' => true,

            'message' =>
                'User Created Successfully',

            'data' => $user,

        ], 201);
    }


    // =====================================================
    // UPDATE USER
    // =====================================================

    public function update(
        Request $request,
        $id
    ) {

        $user =
            User::findOrFail($id);


        // =================================================
        // SAVE OLD VALUES
        // =================================================

        $oldValues =
            $this->userLogData($user);


        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],

            'role' => [
                'required',
                'in:admin,cashier',
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],

            'profile_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

        ]);


        // =================================================
        // PASSWORD
        // =================================================

        if (
            !empty($validated['password'])
        ) {

            $validated['password'] =
                Hash::make(
                    $validated['password']
                );

        } else {

            unset(
                $validated['password']
            );
        }


        // =================================================
        // PROFILE IMAGE
        // =================================================

        if (
            $request->hasFile('profile_image')
        ) {

            // Delete old image

            if (
                $user->profile_image &&
                Storage::disk('public')
                    ->exists(
                        $user->profile_image
                    )
            ) {

                Storage::disk('public')
                    ->delete(
                        $user->profile_image
                    );
            }


            // Store new image

            $validated['profile_image'] =
                $request
                    ->file('profile_image')
                    ->store(
                        'profile-images',
                        'public'
                    );
        }


        // =================================================
        // UPDATE
        // =================================================

        $user->update(
            $validated
        );


        // =================================================
        // GET FRESH DATA
        // =================================================

        $user->refresh();


        // =================================================
        // NEW VALUES
        // =================================================

        $newValues =
            $this->userLogData($user);


        // =================================================
        // ACTIVITY LOG - UPDATE
        // =================================================

        ActivityLog::log(
            'UPDATE',
            'USER',
            'Updated user: ' . $user->name,
            $oldValues,
            $newValues
        );


        return response()->json([

            'status' => true,

            'message' =>
                'User Updated Successfully',

            'data' => $user,

        ]);
    }


    // =====================================================
    // DELETE USER
    // =====================================================

    public function destroy($id)
    {
        $user =
            User::findOrFail($id);


        // =================================================
        // SAVE OLD VALUES BEFORE DELETE
        // =================================================

        $oldValues =
            $this->userLogData($user);


        // =================================================
        // DELETE PROFILE IMAGE
        // =================================================

        if (
            $user->profile_image &&
            Storage::disk('public')
                ->exists(
                    $user->profile_image
                )
        ) {

            Storage::disk('public')
                ->delete(
                    $user->profile_image
                );
        }


        // =================================================
        // DELETE USER
        // =================================================

        $user->delete();


        // =================================================
        // ACTIVITY LOG - DELETE
        // =================================================

        ActivityLog::log(
            'DELETE',
            'USER',
            'Deleted user: ' . $oldValues['name'],
            $oldValues,
            null
        );


        return response()->json([

            'status' => true,

            'message' =>
                'User Deleted Successfully',

        ]);
    }
}