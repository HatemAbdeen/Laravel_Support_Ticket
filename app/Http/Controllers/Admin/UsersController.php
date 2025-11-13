<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    // GET /api/admin/users
    public function index()
    {
        return response()->json(User::paginate(20));
    }

    // GET /api/admin/users/{user}
    public function show(User $user)
    {
        return response()->json($user->load('tickets'));
    }

    // PUT /api/admin/users/{user}
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'string|max:255',
            'email' => 'email|unique:users,email,' . $user->id,
            'role' => 'in:user,agent,admin'
        ]);
        $user->update($data);
        return response()->json(['message' => 'User updated', 'user' => $user]);
    }

    // DELETE /api/admin/users/{user}
    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'User deleted']);
    }
}
