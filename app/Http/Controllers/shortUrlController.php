<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\shortUrl;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
class shortUrlController extends Controller
{
    public function shortUrlDesignPage(Request $request){
        return view('shorturl');
    }
    public function generateShortUrl(Request $request)
    {
        $request->validate([
            'long_url' => 'required|url'
        ]);
        do {
            $code = Str::random(8);
        } while (ShortUrl::where('short_url', $code)->exists());
       $user=Auth::User()->id;
        $short = ShortUrl::create([
            'long_url' => $request->long_url,
            'short_url' => $code,
            'user_id'=>$user,
        ]);

        return view('shorturl');
    }
    // Redirect to original url
    public function redirect($short_url){
        $data = ShortUrl::where('short_url', $short_url)->firstOrFail();
        $data->increment('clicks');
        return redirect()->away($data->long_url, 301);
    }

}
