<?php

namespace App\Filament\Resources\TicketResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class AttachmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'attachments';

    protected static ?string $title = 'Přílohy';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('file_path')
                    ->label('Soubor')
                    ->directory('attachments')
                    ->disk('public')
                    ->required()
                    ->acceptedFileTypes(['image/*', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                    ->maxSize(5120)
                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                        if ($state instanceof TemporaryUploadedFile) {
                            $set('file_name', $state->getClientOriginalName());
                            $set('file_size', $state->getSize());
                            $set('mime_type', $state->getMimeType());
                        }
                    })
                    ->live(),
                Forms\Components\TextInput::make('file_name')
                    ->label('Název souboru')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Hidden::make('uploaded_by_user_id')
                    ->default(fn () => auth()->id()),
                Forms\Components\Hidden::make('file_size')
                    ->default(0),
                Forms\Components\Hidden::make('mime_type')
                    ->default('application/octet-stream'),
                Forms\Components\Hidden::make('created_at')
                    ->default(fn () => now()),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('file_name')
            ->columns([
                Tables\Columns\TextColumn::make('file_name')
                    ->label('Název souboru')
                    ->searchable()
                    ->url(fn ($record) => Storage::disk('public')->url($record->file_path))
                    ->openUrlInNewTab(),
                Tables\Columns\TextColumn::make('file_size')
                    ->label('Velikost')
                    ->formatStateUsing(fn ($state) => number_format($state / 1024, 2) . ' KB'),
                Tables\Columns\TextColumn::make('mime_type')
                    ->label('Typ'),
                Tables\Columns\TextColumn::make('uploadedBy.name')
                    ->label('Nahrál'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Nahráno')
                    ->dateTime('d.m.Y H:i'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Nahrát soubor'),
            ])
            ->actions([
                Tables\Actions\Action::make('download')
                    ->label('Stáhnout')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn ($record) => Storage::disk('public')->url($record->file_path))
                    ->openUrlInNewTab(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
