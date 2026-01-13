@php use Illuminate\Support\Facades\Storage; @endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Ticket #{{ $ticket->ticket_number }}
            </h2>
            <a href="{{ route('tickets.index') }}"
               class="text-gray-600 hover:text-gray-900">
                &larr; Zpět na seznam
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session()->has('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Základní informace -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $ticket->title }}</h3>
                        <span class="px-3 py-1 text-sm font-medium rounded-full {{ $this->getStatusColor($ticket->status) }}">
                            {{ $this->getStatusLabel($ticket->status) }}
                        </span>
                    </div>

                    <div class="prose max-w-none mb-6">
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $ticket->description }}</p>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Firma:</span>
                            <p class="font-medium">{{ $ticket->company->name }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Vytvořil:</span>
                            <p class="font-medium">{{ $ticket->createdBy->name }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Garant:</span>
                            <p class="font-medium">{{ $ticket->assignee?->name ?? 'Nepřiřazen' }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Datum poptávky:</span>
                            <p class="font-medium">{{ $ticket->inquiry_date->format('d.m.Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Schválení (pokud čeká) -->
            @if ($ticket->status === 'awaiting_approval' && $pendingApproval && auth()->user()->role === 'client')
                <div class="bg-purple-50 border border-purple-200 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-purple-900 mb-4">Čeká na vaše schválení</h3>
                        <p class="text-purple-700 mb-4">
                            Prosím zkontrolujte odhady níže a rozhodněte o jejich schválení.
                        </p>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Poznámka (povinná při zamítnutí)
                            </label>
                            <textarea
                                wire:model="approvalNote"
                                rows="3"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                placeholder="Vaše poznámka..."
                            ></textarea>
                            @error('approvalNote')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex gap-4">
                            <button
                                wire:click="approveEstimates"
                                class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                            >
                                Schválit odhady
                            </button>
                            <button
                                wire:click="rejectEstimates"
                                class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                            >
                                Zamítnout
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Realizátoři -->
            @if ($ticket->participants->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Realizátoři</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($ticket->participants as $participant)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm
                                    {{ $participant->pivot->is_lead ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $participant->name }}
                                    @if ($participant->pivot->is_lead)
                                        <span class="ml-1 text-xs">(vedoucí)</span>
                                    @endif
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Odhady -->
            @if ($ticket->estimates->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Odhady práce</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Realizátor</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Typ práce</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Hodiny</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Poznámka</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($ticket->estimates as $estimate)
                                        <tr>
                                            <td class="px-4 py-2 text-sm">{{ $estimate->user->name }}</td>
                                            <td class="px-4 py-2 text-sm">{{ $estimate->workType->name }}</td>
                                            <td class="px-4 py-2 text-sm text-right">{{ number_format($estimate->estimated_hours, 2) }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-500">{{ $estimate->note ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-50">
                                    <tr>
                                        <td colspan="2" class="px-4 py-2 text-sm font-semibold">Celkem</td>
                                        <td class="px-4 py-2 text-sm text-right font-semibold">{{ number_format($this->getTotalEstimatedHours(), 2) }} h</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Historie schvalování -->
            @if ($ticket->approvalRequests->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Historie schvalování</h3>
                        <div class="space-y-4">
                            @foreach ($ticket->approvalRequests->sortByDesc('created_at') as $approval)
                                <div class="border-l-4 pl-4 py-2
                                    {{ $approval->response_type === 'approved' ? 'border-green-500' : ($approval->response_type === 'rejected' ? 'border-red-500' : 'border-gray-300') }}">
                                    <p class="text-sm">
                                        <span class="font-medium">{{ $approval->requestedBy->name }}</span>
                                        požádal o schválení
                                        <span class="text-gray-500">{{ $approval->requested_at->format('d.m.Y H:i') }}</span>
                                    </p>
                                    @if ($approval->responded_at)
                                        <p class="text-sm mt-1">
                                            <span class="font-medium">{{ $approval->respondedBy->name }}</span>
                                            @if ($approval->response_type === 'approved')
                                                <span class="text-green-600">schválil</span>
                                            @else
                                                <span class="text-red-600">zamítl</span>
                                            @endif
                                            <span class="text-gray-500">{{ $approval->responded_at->format('d.m.Y H:i') }}</span>
                                        </p>
                                        @if ($approval->response_note)
                                            <p class="text-sm text-gray-600 mt-1 italic">"{{ $approval->response_note }}"</p>
                                        @endif
                                    @else
                                        <p class="text-sm text-yellow-600 mt-1">Čeká na odpověď</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Přílohy -->
            @if ($ticket->attachments->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Přílohy</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach ($ticket->attachments->whereNull('comment_id') as $attachment)
                                <a href="{{ Storage::url($attachment->file_path) }}"
                                   target="_blank"
                                   class="flex items-center p-3 border rounded-lg hover:bg-gray-50">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">
                                            {{ $attachment->file_name }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ number_format($attachment->file_size / 1024, 2) }} KB
                                            &bull; {{ $attachment->uploadedBy->name }}
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Komentáře -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Komentáře</h3>

                    @if (session()->has('comment_success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('comment_success') }}
                        </div>
                    @endif

                    <!-- Seznam komentářů -->
                    <div class="space-y-4 mb-6">
                        @forelse ($ticket->comments->sortByDesc('created_at') as $comment)
                            <div class="border-l-4 border-blue-200 pl-4 py-2">
                                <div class="flex justify-between items-start">
                                    <span class="font-medium text-gray-900">{{ $comment->user->name }}</span>
                                    <span class="text-xs text-gray-500">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                                </div>
                                <p class="text-gray-700 mt-1 whitespace-pre-wrap">{{ $comment->comment }}</p>

                                @if ($comment->attachments->isNotEmpty())
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        @foreach ($comment->attachments as $attachment)
                                            <a href="{{ Storage::url($attachment->file_path) }}"
                                               target="_blank"
                                               class="inline-flex items-center text-xs text-blue-600 hover:underline">
                                                {{ $attachment->file_name }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-gray-500 text-center py-4">Zatím žádné komentáře.</p>
                        @endforelse
                    </div>

                    <!-- Formulář pro nový komentář -->
                    <form wire:submit.prevent="addComment" class="border-t pt-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nový komentář
                            </label>
                            <textarea
                                wire:model="newComment"
                                rows="3"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                placeholder="Napište komentář..."
                            ></textarea>
                            @error('newComment')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Přílohy
                            </label>
                            <input
                                type="file"
                                wire:model="commentAttachments"
                                multiple
                                class="w-full"
                            >
                            <div wire:loading wire:target="commentAttachments" class="text-blue-600 text-sm mt-1">
                                Nahrávám...
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                        >
                            Přidat komentář
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
