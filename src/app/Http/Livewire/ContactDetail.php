<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Contact;

class ContactDetail extends Component
{
    public $showModal = false;
    public $contact = null;
    public $contactId;

    public function mount($contactId)
    {
        $this->contactId = $contactId;
    }

    public function openModal()
    {
        $this->contact = Contact::find($this->contactId);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function deleteContact()
    {
        if ($this->contact) {
            $this->contact->delete();
            $this->showModal = false;
        }
    }

    public function render()
    {
        return view('livewire.contact-detail', [
            'showModal' => $this->showModal,
            'contact' => $this->contact,
        ]);
    }
}
