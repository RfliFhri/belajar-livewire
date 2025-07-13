<?php

namespace App\Livewire\Forms;

use App\Models\contact;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ContactForm extends Form
{
     #[Validate('required|email:dns')]
    public $email = '';

    #[Validate('required|min:3')]
    public $subject = '';

    #[Validate('required|min:3')]
    public $message = '';

    public function store() {
        $this->validate();

        contact::create($this->all());

        $this->reset();
    }
}
