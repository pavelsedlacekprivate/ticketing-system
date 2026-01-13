<?php

namespace App\Filament\Resources\TicketResource\RelationManagers;

use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ParticipantsRelationManager extends RelationManager
{
    protected static string $relationship = 'participants';

    protected static ?string $title = 'Realizátoři';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('Uživatel')
                    ->options(
                        User::whereIn('role', ['admin', 'garant', 'realizator'])
                            ->pluck('name', 'id')
                    )
                    ->required()
                    ->searchable(),
                Forms\Components\Toggle::make('is_lead')
                    ->label('Vedoucí realizátor')
                    ->default(false),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Jméno')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email'),
                Tables\Columns\IconColumn::make('pivot.is_lead')
                    ->label('Vedoucí')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->label('Přidat realizátora')
                    ->preloadRecordSelect()
                    ->recordSelectOptionsQuery(fn ($query) => $query->whereIn('role', ['admin', 'garant', 'realizator']))
                    ->form(fn (Tables\Actions\AttachAction $action): array => [
                        $action->getRecordSelect(),
                        Forms\Components\Toggle::make('is_lead')
                            ->label('Vedoucí realizátor')
                            ->default(false),
                    ]),
            ])
            ->actions([
                Tables\Actions\DetachAction::make()
                    ->label('Odebrat'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DetachBulkAction::make(),
                ]),
            ]);
    }
}
