<?php

namespace App\Filament\Resources\TicketResource\Pages;

use App\Filament\Resources\TicketResource;
use App\Models\Ticket;
use Filament\Resources\Pages\CreateRecord;

class CreateTicket extends CreateRecord
{
    protected static string $resource = TicketResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Vygeneruj ticket number
        $lastTicket = Ticket::where('company_id', $data['company_id'])
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastTicket ? ((int) substr($lastTicket->ticket_number, 3)) + 1 : 1;
        $data['ticket_number'] = sprintf("%03d%03d", $data['company_id'], $sequence);

        // Nastav created_by_user_id na aktuálního uživatele pokud není nastaven
        if (empty($data['created_by_user_id'])) {
            $data['created_by_user_id'] = auth()->id();
        }

        // Nastav inquiry_date pokud není nastaven
        if (empty($data['inquiry_date'])) {
            $data['inquiry_date'] = now();
        }

        return $data;
    }
}
