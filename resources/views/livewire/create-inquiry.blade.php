<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nová poptávka
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    @if (session()->has('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form wire:submit.prevent="submit">
                        <!-- Název -->
                        <div class="mb-4">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                Název <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="title"
                                wire:model="title"
                                maxlength="90"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                placeholder="Stručný popis požadavku"
                            >
                            @error('title') 
                                <span class="text-red-500 text-sm">{{ $message }}</span> 
                            @enderror
                            <p class="text-sm text-gray-500 mt-1">{{ strlen($title) }}/90 znaků</p>
                        </div>

                        <!-- Popis -->
                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                Popis <span class="text-red-500">*</span>
                            </label>
                            <textarea 
                                id="description"
                                wire:model="description"
                                rows="6"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                placeholder="Detailní popis požadavku..."
                            ></textarea>
                            @error('description') 
                                <span class="text-red-500 text-sm">{{ $message }}</span> 
                            @enderror
                        </div>

      <!-- Přílohy -->
<div class="mb-6">
    <label for="attachments" class="block text-sm font-medium text-gray-700 mb-2">
        Přílohy
    </label>
    
    <div wire:loading.remove wire:target="attachments">
        <input 
            type="file" 
            id="attachments"
            wire:model="attachments"
            multiple
            class="w-full"
        >
        <p class="text-sm text-gray-500 mt-1">Maximálně 10 souborů, každý do 5MB (jpg, png, pdf, docx)</p>
    </div>
    
    <div wire:loading wire:target="attachments" class="text-blue-600 font-medium py-4">
        🔄 Nahrávám soubory, prosím čekejte...
    </div>
    
    @error('attachments.*') 
        <span class="text-red-500 text-sm">{{ $message }}</span> 
    @enderror

    @if ($attachments)
        <div class="mt-2">
            <p class="text-sm font-medium">Vybrané soubory:</p>
            <ul class="list-disc list-inside text-sm text-gray-600">
                @foreach ($attachments as $file)
                    <li>{{ $file->getClientOriginalName() }} ({{ round($file->getSize() / 1024, 2) }} KB)</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>

                        <!-- Tlačítka -->
                        <div class="flex gap-4">
                            <button 
    type="submit"
    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow"
>
    Odeslat poptávku
</button>
                            <a 
                                href="{{ route('dashboard') }}"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded inline-block"
                            >
                                Zrušit
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>