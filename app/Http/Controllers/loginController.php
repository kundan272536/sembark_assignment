<?php

namespace App\Http\Controllers;

use App\Models\shortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class loginController extends Controller
{
    public function userLogin(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $user = User::where('email', $request->email)->first();

        // check password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }
        Auth::guard('web')->login($user);
        if($user->role==='SuperAdmin'){
            // $adminIds = User::where('created_by', $user->id)->where('role', 'Admin')->pluck('id')->toArray();
            // $memberIds = User::whereIn('created_by', $adminIds)->where('role', 'Member')->pluck('id')->toArray();
            // $allUserIds = array_merge([$user->id], $adminIds, $memberIds);
            // $urlData = ShortUrl::whereIn('user_id', $allUserIds)->with('user')->get();
            // $data = User::whereIn('id', array_merge($adminIds, $memberIds))->get();
            // // dd("urlData is ",$urlData, "data is ",$data);
            // return view('dashboard', compact('data', 'urlData'));
            // =========================
    // 1️⃣ Get all admins
    // =========================
    $admins = User::where('created_by', $user->id)
                ->where('role', 'Admin')
                ->get();

    $allUserIds = [];

    // =========================
    // 2️⃣ Calculate stats per admin
    // =========================
    foreach ($admins as $admin) {

        // members under this admin
        $memberIds = User::where('created_by', $admin->id)
                        ->pluck('id')
                        ->toArray();

        $ids = array_merge([$admin->id], $memberIds);

        // store for later URL fetch
        $allUserIds = array_merge($allUserIds, $ids);

        // stats
        $admin->total_users = count($memberIds);
        $admin->urls_count  = ShortUrl::whereIn('user_id', $ids)->count();
        $admin->hits_count  = ShortUrl::whereIn('user_id', $ids)->sum('clicks');
    }

    // =========================
    // 3️⃣ Fetch ALL URLs for second table
    // =========================
    $urlData = ShortUrl::whereIn('user_id', $allUserIds)
                ->with('user')
                ->latest()
                ->get();

    $data = $admins;

    return view('dashboard', compact('data', 'urlData'));
        }
        elseif($user->role==='Admin'){
           $childrenIds = $user->children()->pluck('id')->toArray();
           $ids = array_merge([$user->id], $childrenIds);
           $urlData = ShortUrl::whereIn('user_id', $ids)->with('user')->get();
           $data = User::where('created_by', $user->id)
            ->withCount('shortUrls')
            ->withSum('shortUrls', 'clicks')
            ->get();
           return view('dashboard', compact('data', 'urlData'));
        }
        else{
            $urlData = ShortUrl::where('user_id', $user->id)->with('user')->get();
            return view('dashboard', compact('urlData'));
        }
        
    }



    public function logout(){
        Auth::logout();
        return redirect('/');
    }
}
