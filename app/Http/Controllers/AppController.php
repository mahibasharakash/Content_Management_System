<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AppController extends Controller
{

    public function app() { return view('app'); }

    public function index(Request $request): \Illuminate\Http\JsonResponse
    {
        $search = $request->input('search');
        $perPage = (int) $request->input('per_page', 20);
        $query = User::query();
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }
        $users = $query->orderBy('id', 'desc')->paginate($perPage);
        $from = ($users->currentPage() - 1) * $users->perPage() + 1;
        $to = $from + $users->count() - 1;
        $total = $users->total();
        return response()->json([
            'items' => $users->items(),
            'pagination' => [
                'current_page' => $users->currentPage(),
                'per_page' => $users->perPage(),
                'total' => $total,
                'from' => $from,
                'to' => $to,
                'display_text' => "{$from} - {$to} out of {$total}",
            ],
        ]);
    }

    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'password' => 'required|min:6|confirmed',
        ]);
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'] ?? null,
            'address' => $validated['address'] ?? null,
            'password' => bcrypt($validated['password']),
        ]);
        return response()->json([ 'message' => 'User created successfully.', 'data' => $user ], 201);
    }

    public function show($id): \Illuminate\Http\JsonResponse
    {
        $user = User::find($id);
        if (!$user) { return response()->json([ 'message' => 'User not found.' ], 404); }
        return response()->json([ 'data' => $user ]);
    }

    public function update(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        $user = User::find($id);
        if (!$user) { return response()->json([ 'message' => 'User not found.' ], 404); }
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $id,
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'password' => 'nullable|min:6|confirmed',
        ]);
        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }
        $user->fill(collect($validated)->except(['name', 'email', 'password', 'phone_number', 'address'])->toArray());
        $user->save();
        return response()->json([
            'message' => 'User updated successfully.',
            'data'    => $user,
        ]);
    }

    public function delete($id): \Illuminate\Http\JsonResponse
    {
        $user = User::find($id);
        if (!$user) { return response()->json([ 'message' => 'User not found.' ], 404); }
        $user->delete();
        return response()->json([ 'message' => 'User deleted successfully.']);
    }

}
