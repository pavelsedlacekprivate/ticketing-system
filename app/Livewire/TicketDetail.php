<?php

namespace App\Livewire;

use App\Models\Ticket;
use App\Models\Comment;
use App\Models\ApprovalRequest;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class TicketDetail extends Component
{
    use WithFileUploads;

    public Ticket $ticket;
    public $newComment = '';
    public $commentAttachments = [];
    public $approvalNote = '';

    protected $rules = [
        'newComment' => 'required|min:3',
        'commentAttachments.*' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf,docx',
    ];

    protected $messages = [
        'newComment.required' => 'Komentář je povinný.',
        'newComment.min' => 'Komentář musí mít alespoň 3 znaky.',
    ];

    public function mount(Ticket $ticket)
    {
        $user = Auth::user();

        // Klienti vidí pouze tickety své firmy
        if ($user->role === 'client' && $ticket->company_id !== $user->company_id) {
            abort(403);
        }

        $this->ticket = $ticket;
    }

    public function addComment()
    {
        $this->validate([
            'newComment' => 'required|min:3',
        ]);

        $user = Auth::user();

        $comment = Comment::create([
            'ticket_id' => $this->ticket->id,
            'user_id' => $user->id,
            'comment' => $this->newComment,
        ]);

        // Uložit přílohy ke komentáři
        foreach ($this->commentAttachments as $file) {
            $path = $file->store('attachments', 'public');

            \App\Models\Attachment::create([
                'ticket_id' => $this->ticket->id,
                'comment_id' => $comment->id,
                'uploaded_by_user_id' => $user->id,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'created_at' => now(),
            ]);
        }

        $this->newComment = '';
        $this->commentAttachments = [];

        $this->ticket->refresh();

        session()->flash('comment_success', 'Komentář byl přidán.');
    }

    public function approveEstimates()
    {
        $user = Auth::user();

        // Najít aktivní žádost o schválení
        $request = $this->ticket->approvalRequests()
            ->whereNull('responded_at')
            ->first();

        if ($request) {
            $request->update([
                'responded_by_user_id' => $user->id,
                'responded_at' => now(),
                'response_type' => 'approved',
                'response_note' => $this->approvalNote,
            ]);

            $this->ticket->update([
                'status' => 'open',
            ]);

            session()->flash('success', 'Odhady byly schváleny.');
        }

        $this->ticket->refresh();
        $this->approvalNote = '';
    }

    public function rejectEstimates()
    {
        $this->validate([
            'approvalNote' => 'required|min:10',
        ], [
            'approvalNote.required' => 'Při zamítnutí je důvod povinný.',
            'approvalNote.min' => 'Důvod musí mít alespoň 10 znaků.',
        ]);

        $user = Auth::user();

        $request = $this->ticket->approvalRequests()
            ->whereNull('responded_at')
            ->first();

        if ($request) {
            $request->update([
                'responded_by_user_id' => $user->id,
                'responded_at' => now(),
                'response_type' => 'rejected',
                'response_note' => $this->approvalNote,
            ]);

            $this->ticket->update([
                'status' => 'in_review',
            ]);

            session()->flash('success', 'Odhady byly zamítnuty. Ticket je vrácen k přepracování.');
        }

        $this->ticket->refresh();
        $this->approvalNote = '';
    }

    public function getStatusLabel(string $status): string
    {
        return match ($status) {
            'inquiry' => 'Poptávka',
            'open' => 'Otevřený',
            'on_hold' => 'Pozastavený',
            'awaiting_approval' => 'Čeká na schválení',
            'in_review' => 'Probíhá připomínkování',
            'closed' => 'Uzavřený',
            default => $status,
        };
    }

    public function getStatusColor(string $status): string
    {
        return match ($status) {
            'inquiry' => 'bg-gray-100 text-gray-800',
            'open' => 'bg-blue-100 text-blue-800',
            'on_hold' => 'bg-yellow-100 text-yellow-800',
            'awaiting_approval' => 'bg-purple-100 text-purple-800',
            'in_review' => 'bg-orange-100 text-orange-800',
            'closed' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getTotalEstimatedHours(): float
    {
        return $this->ticket->estimates->sum('estimated_hours');
    }

    public function render()
    {
        $this->ticket->load([
            'company',
            'createdBy',
            'assignee',
            'participants',
            'estimates.user',
            'estimates.workType',
            'comments.user',
            'comments.attachments',
            'attachments.uploadedBy',
            'approvalRequests.requestedBy',
            'approvalRequests.respondedBy',
        ]);

        $pendingApproval = $this->ticket->approvalRequests()
            ->whereNull('responded_at')
            ->first();

        return view('livewire.ticket-detail', [
            'pendingApproval' => $pendingApproval,
        ])->layout('layouts.app');
    }
}
