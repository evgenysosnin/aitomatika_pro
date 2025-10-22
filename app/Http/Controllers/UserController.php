<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::notDeleted()->paginate(15);
        
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // Проверяем, что пользователь не удален
        if ($user->isDeleted()) {
            abort(404, 'Пользователь не найден.');
        }
        
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        // Проверяем, что пользователь не удален
        if ($user->isDeleted()) {
            abort(404, 'Пользователь не найден.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'is_admin' => 'boolean',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'is_admin' => $request->has('is_admin'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Пользователь успешно обновлен.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Нельзя удалить самого себя
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Нельзя удалить самого себя.');
        }

        // Проверяем, что пользователь не уже удален
        if ($user->isDeleted()) {
            return redirect()->route('users.index')->with('error', 'Пользователь уже удален.');
        }

        $user->softDelete();

        return redirect()->route('users.index')->with('success', 'Пользователь успешно удален.');
    }

    /**
     * Display a listing of deleted users.
     */
    public function deleted()
    {
        $users = User::softDeleted()->paginate(15);
        
        return view('users.deleted', compact('users'));
    }

    /**
     * Restore the specified user.
     */
    public function restore(User $user)
    {
        if (!$user->isDeleted()) {
            return redirect()->route('users.deleted')->with('error', 'Пользователь не удален.');
        }

        $user->restore();

        return redirect()->route('users.deleted')->with('success', 'Пользователь успешно восстановлен.');
    }

    /**
     * Permanently delete the specified user.
     */
    public function forceDelete(User $user)
    {
        if (!$user->isDeleted()) {
            return redirect()->route('users.deleted')->with('error', 'Пользователь не удален.');
        }

        $user->forceDelete();

        return redirect()->route('users.deleted')->with('success', 'Пользователь полностью удален.');
    }

    /**
     * Show user settings page.
     */
    public function settings()
    {
        $user = auth()->user();
        return view('users.settings', compact('user'));
    }

    /**
     * Update user settings.
     */
    public function updateSettings(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $data = [
            'name' => $request->name,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('user.settings')->with('success', 'Настройки успешно обновлены.');
    }
}
