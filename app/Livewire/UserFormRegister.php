<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class UserFormRegister extends Component
{
    use WithFileUploads;

     #[Validate('required|min:3')]
    public $name = '';
    
    #[Validate('required|email:dns|unique:users')]
    public $email = '';

    #[Validate('required|min:3')]
    public $password = '';

    #[Validate('image|max:5000')]
    public $avatar;

    public function CreateUser() {

        // $validated = $this->validate([ 
        //     'name' => 'required|min:3',
        //     'email' => 'required|email:dns|unique:users',
        //     'password' => 'required|min:3',
        // ]);

         $validated = $this->validate();

         if($this->avatar){
            $validated['avatar'] = $this->avatar->store('avatar', 'public');
         }

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'avatar' => $validated['avatar'],
        ]);

        $this->reset();

        session()->flash('success', 'new users successfuly created!');

        $this->dispatch('user-create');
    }

    public function render()
    {
        return view('livewire.user-form-register');
    }
}
