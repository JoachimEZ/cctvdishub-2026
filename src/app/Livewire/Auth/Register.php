<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Register extends Component
{
    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $nik;
    public $no_kk;
    public $phone;
    public $address;
    public $gender;
    public $birth_date;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'nik' => 'required|string|max:16|unique:users',
        'no_kk' => 'required|string|max:16',
        'phone' => 'required|string|max:20',
        'address' => 'required|string',
        'gender' => 'required|in:Laki-laki,Perempuan',
        'birth_date' => 'required|date',
    ];

    public function register()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'nik' => $this->nik,
            'no_kk' => $this->no_kk,
            'phone' => $this->phone,
            'address' => $this->address,
            'gender' => $this->gender,
            'birth_date' => $this->birth_date,
        ]);

        // If you are using Spatie roles, you could assign a citizen role here
        // $user->assignRole('citizen');

        Auth::login($user);

        return redirect()->intended('/dashboard');
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
