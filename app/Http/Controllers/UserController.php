<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users=User::all();
        return view('users.index',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
                'name'=> 'required|string',
                'email'=>'required|email|unique:users,email',
                'password'=>'required|string|min:8|confirmed'

        ]);


        $user=new User();
        $user->name=$request->name;
        $user->email=$request->email;
        $user->password=Hash::make($request->password);

        $user->save();
        return redirect()->route('user.index');

    }

    /**
     * Display the specified resource.
     */
   public function show(string $id)
{
    $user = User::with(['seller', 'orders'])->findOrFail($id);

    return view('users.show', compact('user'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user=User::findOrFail($id);
        return view('users.edit',compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
            $request->validate([
            'name'=>'string|required',
           'email' => 'required|email|unique:users,email,' . $id,

        ]);

        $user=User::findOrFail($id);
        $user->name = $request->name;
       $user->email = $request->email;
       $user->save();
               return redirect()->route('user.index');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user=User::findOrFail($id);
               // dd($user);

        $user->delete();
           return redirect()->route('user.index');

    }
}
