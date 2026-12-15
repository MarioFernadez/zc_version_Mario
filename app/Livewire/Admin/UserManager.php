<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UserManager extends Component
{
    use WithPagination;

    public $search = '';
    public $roleFilter = '';

    public function mount()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updateUserRole($userId, $newRole)
    {
        $user = User::findOrFail($userId);
        
        // Prevent admin from removing their own admin role to avoid lockouts
        if ($user->id === auth()->id() && $newRole !== 'admin') {
            session()->flash('error', 'No puedes quitarte el rol de administrador a ti mismo.');
            return;
        }

        $user->update(['role' => $newRole]);
        session()->flash('message', "Rol de usuario actualizado a $newRole.");
    }

    public function verifyUser($userId)
    {
        $user = User::findOrFail($userId);
        $user->forceFill([
            'email_verified_at' => now(),
        ])->save();

        session()->flash('message', "El email de {$user->name} ha sido verificado manualmente.");
    }


    public function deleteUser($userId)
    {
        $user = User::findOrFail($userId);

        if ($user->id === auth()->id()) {
            session()->flash('error', 'No puedes eliminar tu propia cuenta desde aquí.');
            return;
        }

        $user->delete();
        session()->flash('message', 'Usuario eliminado con éxito.');
    }

    public function render()
    {
        $query = User::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'ilike', '%' . $this->search . '%')
                  ->orWhere('email', 'ilike', '%' . $this->search . '%');
            });
        }

        if ($this->roleFilter) {
            $query->where('role', $this->roleFilter);
        }

        $users = $query->latest()->paginate(10);

        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'users' => User::where('role', 'user')->count(),
        ];

        return view('livewire.admin.user-manager', [
            'users' => $users,
            'stats' => $stats,
        ])->layout('layouts.app');
    }
}
