<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function register(Request $request)
    {
        User::create([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'email' => $request->email,
            'password' => $request->password,
            'address' => $request->address,
            'phone' => $request->phone,
        ]);
        return response()->json(["msg" => "register successfully"]);
    }
    public function login(Request $request)
    {
        $credntial = $request->only('email', 'password');
        if (!Auth::attempt(($credntial))) {
            return response()->json(["msg", "inavlid credintial"]);
        }
        $user = Auth::user();
        $token = $user->createToken('token')->plainTextToken;
        return response()->json(["msg" => "logged successfully", "user" => $user, "token" => $token]);
    }
    public function user(Request $request)
    {
        if (Auth::check($request->user())) {
            return response()->json(["msg" => "user logged in", "user" => Auth::user()]);
        }
        return response()->json(["msg" => "user not found"]);
    }
    public function logout(Request $request)
    {
        if ($request->user()) {
            $request->user()->tokens()->delete();
            return response()->json(["msg" => "logged out successfully"]);
        }
        return response()->json(["msg" => "invalid"]);
    }
    public function users()
    {
        return response()->json(User::all());
    }
    public function editrole(Request $request, User $id)
    {
        $id->role = $request->role;
        $id->save();

        return response()->json([
            'msg' => 'updated successfully',
            'user' => $id
        ]);
    }
}
