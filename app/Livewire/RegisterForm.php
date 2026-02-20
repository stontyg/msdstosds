<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Signup;

class RegisterForm extends Component
{
    public string $name = '';
    public string $email = '';
    public string $company = '';
    public bool $submitted = false;

    protected $rules = [
        'name' => 'required|min:2|max:100',
        'email' => 'required|email|max:255',
        'company' => 'nullable|max:255',
    ];

    public function submit()
    {
        $this->validate();

        Signup::updateOrCreate(
            ['email' => $this->email],
            ['name' => $this->name, 'company' => $this->company]
        );

        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.register-form');
    }
}
