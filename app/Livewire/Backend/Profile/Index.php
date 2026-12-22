<?php

namespace App\Livewire\Backend\Profile;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Index extends Component
{
    public $name, $email, $current_password, $password, $password_confirmation;

    public function mount()
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    public function updateProfile()
    {
        $user = Auth::user();
        $data = $this->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);
        $user->update($data);
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Profile updated successfully!']);
    }

    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();
        if (!Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'Current password is incorrect.');
            return;
        }

        $user->update(['password' => $this->password]); // hashed by the model cast
        $this->reset(['current_password', 'password', 'password_confirmation']);
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Password changed successfully!']);
    }

    public function render()
    {
        return view('livewire.backend.profile.index');
    }
}
