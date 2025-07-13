<?php

namespace App\Livewire;

use App\Livewire\Forms\ContactForm;
use App\Models\contact as ModelsContact;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Title('Contacts Page')]
class Contact extends Component
{
    public ContactForm $form;

    public function contactFormSubmit() {
        $this->form->store();
        session()->flash('success', 'new message successfuly send!');
    }

    public function render()
    {
        return view('livewire.contact');
    }
}
