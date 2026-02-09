<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class adminController extends Controller
{
    public function superInvite(Request $request){
       return view('superinvite');
    }
    
    public function adminInvite(Request $request){
        return view('admininvite');
    }

    public function superAddMember(Request $request){
        $validatedData=$request->validate([
            'name'=>'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required'
        ]);
        $data=User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>'Admin',
            'created_by'=>Auth::User()->id,
        ]);
        if($data){
            $userData=User::where('created_by',Auth::User()->id)->get();
            return view('dashboard',compact('userData'));
        }
        else{
            return response()->json([
                'status'=>false,
                'message'=>'Something went wrong',
            ]);
        }
        
    }

    public function adminAddMember(Request $request){
        $validatedData=$request->validate([
            'name'=>'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'role'=>'required',
        ]);
        $data=User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>$request->role,
            'created_by'=>Auth::User()->id,
        ]);
        if($data){
            $userData=User::where('created_by',Auth::User()->id)->get();
            return view('dashboard',compact('userData'));
        }
        else{
            return response()->json([
                'status'=>false,
                'message'=>'Something went wrong',
            ]);
        }
        
    }

}
