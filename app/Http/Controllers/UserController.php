<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function userlist(){
        $users = User::all()->where('role', 'user');
        return view('admin.userlist', compact('users'));
    }


    public function BlockedUser(){
        return view('BlockedUser');
    }
    public function blockuser($id)
{
    try {
        $user = User::findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);

        return redirect()->route('userlist')->with('success', 'User status updated successfully.');
    } catch (\Exception $e) {
        return redirect()->route('userlist')->with('error', 'Failed to update user: ' . $e->getMessage());
    }
}


    public function deleteuser($id){
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('userlist')->with('success', 'User deleted successfully.');
    }
}  
