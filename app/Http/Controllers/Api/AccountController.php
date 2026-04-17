<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AccountController extends Controller
{
    /**
     * Create a new AccountController instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Update user profile information.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProfile(Request $request)
    {
        $user = User::findOrFail(Auth::user()->id);

        try {
            DB::beginTransaction();
            if (!$user->updateUserInfo($request, true)) {
                DB::rollBack();
                return response()->json(['message' => 'Failed to update user info.'], 500);
            }

            $oldProfilePicture = $user->profile_picture;
            $oldSignature = $user->signature;

            if ($request->has('profile_picture') && $request->file('profile_picture')) {
                $extension = pathinfo($request->file('profile_picture')->getClientOriginalName(), PATHINFO_EXTENSION);
                $user->profile_picture = time().'.'.$extension;
                Storage::putFileAs('', $request->file('profile_picture'), 'public/profile/'.$user->profile_picture);
            }
            if ($request->has('signature') && $request->file('signature')) {
                $extension = pathinfo($request->file('signature')->getClientOriginalName(), PATHINFO_EXTENSION);
                $user->signature = time().'.'.$extension; 
                Storage::putFileAs('', $request->file('signature'), 'public/signature/'.$user->signature);
            }
            
            if(!$user->save()) {
                DB::rollBack();
                return response()->json(['message' => 'Failed to save user data.'], 500);
            }

            // delete old picture
            if ($request->has('profile_picture') && $request->file('profile_picture')) {
                Storage::delete('public/profile/'.$oldProfilePicture);
            }
            if ($request->has('signature') && $request->file('signature')) {
                Storage::delete('public/signature/'.$oldSignature);
            }
            
            DB::commit();
            
            // Refresh user data to return
            $user->refresh();
            $user->load('userInfo');
            
            return response()->json([
                'message' => 'Profile updated successfully.',
                'user' => $user
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update profile.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Change user password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::findOrFail(Auth::user()->id); 
        
        if (!Hash::check($request->old_password, $user->password)) { 
            return response()->json(['message' => 'Incorrect old password'], 400);
        }

        $user->password = $request->password;
        
        if($user->save()) {
            return response()->json(['message' => 'Password changed successfully.']);
        } else {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }
}
