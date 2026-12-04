<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
class UserController extends Controller
{
    public function store(Request $r)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        User::create($r->validate(['name' => 'required|max:100', 'email' => 'required|email|unique:users', 'password' => 'required|min:6', 'role' => 'required|in:admin,cashier']));
        return back()->with('ok', 'User added');
    }
    public function destroy(User $user)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        abort_if($user->id === auth()->id(), 422, 'You cannot delete yourself');
        $user->delete(); return back()->with('ok', 'User deleted');
    }
}
