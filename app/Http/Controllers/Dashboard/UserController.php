<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:user-list', only: ['index']),
            new Middleware('permission:user-create', only: ['create']),
            new Middleware('permission:user-edit', only: ['edit']),
            new Middleware('permission:user-delete', only: ['delete']),
          
        ];
    } 
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('admin.users.index',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create',compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
      //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        return view('admin.users.edit',compact('user','roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validateData = $request->validate([
            'name'=> 'required',
            'email'=>'email|required',
            'password'=> 'required|min:6|confirmed',
            // 'role'=>'required',
        ]);
       $user = User::findOrFail($id);
       $user->name = $request->name;
       $user->email = $request->email;
       $user->password = $request->password;
       $user->save();
       $user->syncRoles($request->role);
       return redirect()->route('users.index')->with('success','user updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('users.index')->with('success','user deleted successfully');
    }

    public function updateProfile(Request $request){
        // dd($request->all());
        $user = Auth::user();


        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password'=> 'required|min:6|confirmed',

        ]);
         // Update user information
         $user->name = $request->name;
         $user->email = $request->email;
         
         if ($request->filled('password')) {
             $user->password = Hash::make($request->password);
         }

         $user->save();
 
         return redirect()->back()->with('success', 'Profile updated successfully!');
    }


    public function updateTwoFactor(Request $request)
    {
        $user = Auth::user();
        
        // Update using the boolean helper
        $user->enable_two_factor_auth = $request->boolean('enable_two_factor_auth');
        
        $user->save();
    
        // Optionally return the new state
        return response()->json([
            'status'  => 'success',
            'enabled' => $user->enable_two_factor_auth
        ]);
    }
}
