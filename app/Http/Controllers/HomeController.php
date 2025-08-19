<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return redirect('user/item');
    }

    public function profile(){
        $user = auth()->user();
        return view('user.dashboard.profile', ['user'=>$user]);
    }

    public function update(Request $data){
        $data->validate([
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'max:255'],
            'description' => ['required', 'min:20']
               ]);
       User::where('id', userdetails('id'))->update([
            'name' => $data['name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'],
            'description' => $data['description'],
       ]);
       return redirect()->back()->with('success', 'Profile Upated Successfully');
    }

    public function user($user = null){
      if(isset($user)){
          $user =  User::with(['items', 'reviews'])->findOrFail($user);
      } else{
         $user =  User::with(['items', 'reviews'])->findOrFail(userdetails('id'));
      }
           return view('user.profile', ['user'=>$user]);
    }
}
