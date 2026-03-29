<?php

namespace App\Http\Controllers;

use App\Http\Requests\AccountInfoRequest;
use App\Http\Requests\ChangePasswordRequest;
use App\Models\User;
use App\Models\UserInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    public function index()
    {   
        // if(Auth::guest()) {
        //     return redirect()->route('login.show');
        // }

        $data['user'] = User::find(Auth::id());
        $user = User::with(['userInfo'])->find(Auth::id());
        if (isset($user->userInfo) && !$user->isAdmin()) {
            if ($user->userInfo->type == UserInfo::TYPE_EXTERNAL) {
                $decoded = json_decode($user->userInfo->external_attributes, false);
                $data['division'] = $decoded->division;
                $data['duty'] = $decoded->duty;
                $data['department'] = $decoded->department;
                $data['type'] = 'Eksternal';
            } else {
                $data['division'] = $user->userInfo->division ? $user->userInfo->division->name : NULL;
                $data['duty'] = $user->userInfo->duty->name;
                $data['department'] = $user->userInfo->department ? $user->userInfo->department->name : NULL;
                $data['type'] = 'Internal';
            }
        } else {
            $data['department'] = '-';
            $data['division'] = '-';
            $data['duty'] = '-';
            $data['type'] = '-';
        }
        return view('account.index', $data);
    }

    public function updateInfo(Request $request)
    {
        // dd($request->all());
        $user = User::findOrFail(Auth::user()->id);
        try {
            DB::beginTransaction();
            if ($user->updateUserInfo($request, true)) {
                $oldProfilePicture = $user->profile_picture;
                $oldSignature = $user->signature;

                if ($request->has('profile_picture')) {
                    $extension = pathinfo($request->file('profile_picture')->getClientOriginalName(), PATHINFO_EXTENSION);
                    $user->profile_picture = time().'.'.$extension;
                    Storage::putFileAs('', $request->file('profile_picture'), 'public/profile/'.$user->profile_picture);
                }
                if ($request->has('signature')) {
                    $extension = pathinfo($request->file('signature')->getClientOriginalName(), PATHINFO_EXTENSION);
                    $user->signature = time().'.'.$extension; 
                    Storage::putFileAs('', $request->file('signature'), 'public/signature/'.$user->signature);
                }
               
                if($user->save()) {
                    // delete old picture
                    if ($request->has('profile_picture')) {
                        Storage::delete('public/profile/'.$oldProfilePicture);
                    }
                    if ($request->has('signature')) {
                        Storage::delete('public/signature/'.$oldSignature);
                    }
                }
            }
            DB::commit();
            return redirect()->route('account.index')->withSuccess(__('Data updated successfully.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }

    }

    public function updatePassword(Request $request)
    {
        $user = User::findOrFail(Auth::user()->id); 
        if (!Hash::check($request->old_password, $user->password)) { 
            return redirect()->back()->with('error', 'Incorrect old password');
        }

        if ($request->password != $request->confirmation_password) {
            return redirect()->back()->with('error', 'Password not match');
        }
           
        $user->password = $request->password;
        if($user->save()) {
            return redirect()->back()->with('success', 'Password changed');
        } else {
            return redirect()->back()->with('error', 'Something when wrong');
        }
    }
}
