<?php

namespace App\Livewire;

use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateInquiry extends Component
{
    use WithFileUploads;

    public $title = '';
    public $description = '';
    public $attachments = [];

    protected $rules = [
        'title' => 'required|max:90',
        'description' => 'required',
        'attachments.*' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf,docx',
    ];

    protected $messages = [
        'title.required' => 'Název je povinný.',
        'title.max' => 'Název může mít maximálně 90 znaků.',
        'description.required' => 'Popis je povinný.',
        'attachments.*.max' => 'Soubor může mít maximálně 5MB.',
        'attachments.*.mimes' => 'Povolené typy: jpg, png, pdf, docx.',
    ];

    public function submit()
    {
        $this->validate();

        $user = Auth::user();

        // Vygeneruj ticket number
        $lastTicket = Ticket::where('company_id', $user->company_id)
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastTicket ? ((int) substr($lastTicket->ticket_number, 3)) + 1 : 1;
        $ticketNumber = sprintf("%03d%03d", $user->company_id, $sequence);

        // Vytvoř ticket
        $ticket = Ticket::create([
            'ticket_number' => $ticketNumber,
            'title' => $this->title,
            'description' => $this->description,
            'status' => 'inquiry',
            'company_id' => $user->company_id,
            'created_by_user_id' => $user->id,
            'inquiry_date' => now(),
        ]);

        // Ulož přílohy
        foreach ($this->attachments as $file) {
            $path = $file->store('attachments', 'public');
            
            \App\Models\Attachment::create([
                'ticket_id' => $ticket->id,
                'uploaded_by_user_id' => $user->id,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'created_at' => now(),
            ]);
        }

        session()->flash('success', 'Poptávka byla úspěšně vytvořena! Číslo: #' . $ticketNumber);

        return redirect()->route('dashboard');
    }

   public function render()
{
    return view('livewire.create-inquiry')
        ->layout('layouts.app');
}
}