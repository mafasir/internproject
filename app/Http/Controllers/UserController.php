<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::select('id', 'name', 'email')->get();
        return view('user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    try {
        $validated_data=$request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
        ]);
        User::create([
            'name' => $validated_data['name'],
            'email' => $validated_data['email'],
            'password' => Hash::make($validated_data['password']),
        ]);
        return response()->json(['success' => 'User created successfully']);
    } catch (\Exception $e) {
        return response()->json(['error' => 'User creation failed'], 500);
    }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::find($id);
        if($user){
            $user = User::where('id', $id)->select('id', 'name', 'email')->first();
            return view('user.edit', compact('user'));
        }else{
            return response()->json(['error' => 'User not found'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
        $validated_data=$request->validate([
            'name' => 'required:string',
            'email' => 'required|email',
            'password' => 'nullable|min:8',
        ]);
        $user = User::find($id);
        if($user){
            if(User::where('email', $validated_data['email'])->where('id', '!=', $id)->exists()){
                return response()->json(['error' => 'Email already exists'], 400);
            }
            if($request->password){
                $validated_data['password'] = Hash::make($validated_data['password']);
            }
            $user->update($validated_data);
            return response()->json(['success' => 'User updated successfully']);
        }else{
            return response()->json(['error' => 'User not found'], 404);
        }
        } catch (\Exception $e) {
            return response()->json(['error' => 'User update failed'], 500);
        }
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
        $user = User::find($id);
        if($user){
            $user->delete();
            return response()->json(['success' => 'User deleted successfully']);
        }else{
            return response()->json(['error' => 'User not found'], 404);
        }
        } catch (\Exception $e) {
            return response()->json(['error' => 'User deletion failed'], 500);
        }
    }
}
