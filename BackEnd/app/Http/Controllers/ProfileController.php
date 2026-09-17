<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * ============================================================
     * PROFILE LOG DATA
     * ============================================================
     */
    private function profileLogData($user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'profile_image' => $user->profile_image,
        ];
    }

    /**
     * ============================================================
     * GET MY PROFILE
     * ============================================================
     */
    public function show(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'message' => 'Profile loaded successfully.',
            'user' => $user,
        ]);
    }


    /**
     * ============================================================
     * UPDATE MY PROFILE
     * ============================================================
     */
    public function update(Request $request)
    {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | SAVE OLD VALUES
        |--------------------------------------------------------------------------
        */

        $oldValues = $this->profileLogData($user);


        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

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
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | UPDATE PROFILE
        |--------------------------------------------------------------------------
        */

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        $user->save();

        $user->refresh();


        /*
        |--------------------------------------------------------------------------
        | SAVE NEW VALUES
        |--------------------------------------------------------------------------
        */

        $newValues = $this->profileLogData($user);


        /*
        |--------------------------------------------------------------------------
        | ACTIVITY LOG - UPDATE
        |--------------------------------------------------------------------------
        */

        ActivityLog::log(
            'UPDATE',
            'PROFILE',
            'Updated own profile: ' . $user->name,
            $oldValues,
            $newValues
        );


        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'message' => 'Profile updated successfully.',
            'user' => $user,
        ]);
    }


    /**
     * ============================================================
     * UPDATE PROFILE IMAGE
     * ============================================================
     */
    public function updateImage(Request $request)
    {
        $user = $request->user();


        /*
        |--------------------------------------------------------------------------
        | SAVE OLD VALUES
        |--------------------------------------------------------------------------
        */

        $oldValues = $this->profileLogData($user);


        /*
        |--------------------------------------------------------------------------
        | VALIDATE IMAGE
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'profile_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | DELETE OLD IMAGE
        |--------------------------------------------------------------------------
        */

        if ($user->profile_image) {

            $oldImage = $user->profile_image;

            // Remove /storage/ if it exists
            $oldImage = str_replace(
                '/storage/',
                '',
                $oldImage
            );

            $oldImage = str_replace(
                'storage/',
                '',
                $oldImage
            );

            if (
                Storage::disk('public')->exists($oldImage)
            ) {
                Storage::disk('public')->delete($oldImage);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | STORE NEW IMAGE
        |--------------------------------------------------------------------------
        */

        $path = $request
            ->file('profile_image')
            ->store('profile-images', 'public');


        /*
        |--------------------------------------------------------------------------
        | SAVE NEW IMAGE PATH
        |--------------------------------------------------------------------------
        */

        $user->profile_image = $path;

        $user->save();

        $user->refresh();


        /*
        |--------------------------------------------------------------------------
        | SAVE NEW VALUES
        |--------------------------------------------------------------------------
        */

        $newValues = $this->profileLogData($user);


        /*
        |--------------------------------------------------------------------------
        | ACTIVITY LOG - UPDATE
        |--------------------------------------------------------------------------
        */

        ActivityLog::log(
            'UPDATE',
            'PROFILE',
            'Updated profile image for: ' . $user->name,
            $oldValues,
            $newValues
        );


        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'message' => 'Profile image updated successfully.',
            'user' => $user,
            'image_url' => asset('storage/' . $path),
        ]);
    }


    /**
     * ============================================================
     * CHANGE PASSWORD
     * ============================================================
     */
    public function changePassword(Request $request)
    {
        $user = $request->user();


        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'current_password' => [
                'required',
                'string',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | CHECK CURRENT PASSWORD
        |--------------------------------------------------------------------------
        */

        if (
            !Hash::check(
                $validated['current_password'],
                $user->password
            )
        ) {
            return response()->json([
                'message' => 'Current password is incorrect.',
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE PASSWORD
        |--------------------------------------------------------------------------
        */

        $user->password = Hash::make(
            $validated['password']
        );

        $user->save();


        /*
        |--------------------------------------------------------------------------
        | ACTIVITY LOG - PASSWORD CHANGE
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        | Never store current_password, new password,
        | or hashed password in the activity log.
        |
        */

        ActivityLog::log(
            'UPDATE',
            'PROFILE',
            'Changed account password for: ' . $user->name,
            null,
            [
                'user_id' => $user->id,
                'password_changed' => true,
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'message' => 'Password changed successfully.',
        ]);
    }
}