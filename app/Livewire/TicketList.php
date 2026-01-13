<?php

namespace App\Livewire;

use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class TicketList extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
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

    public function render()
    {
        $user = Auth::user();

        $query = Ticket::query();

        // Klienti vidí pouze tickety své firmy
        if ($user->role === 'client') {
            $query->where('company_id', $user->company_id);
        }
        // Realizátoři vidí tickety, kde jsou přiřazeni jako realizátoři
        elseif ($user->role === 'realizator') {
            $query->where(function ($q) use ($user) {
                $q->whereHas('participants', function ($p) use ($user) {
                    $p->where('user_id', $user->id);
                })->orWhere('assignee_id', $user->id);
            });
        }
        // Admin a garant vidí všechny tickety

        $tickets = $query
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('ticket_number', 'like', '%' . $this->search . '%')
                      ->orWhere('title', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->with(['createdBy', 'assignee', 'company'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('livewire.ticket-list', [
            'tickets' => $tickets,
        ])->layout('layouts.app');
    }
}
