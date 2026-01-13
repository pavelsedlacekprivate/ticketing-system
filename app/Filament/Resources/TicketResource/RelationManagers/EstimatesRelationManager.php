<?php

namespace App\Filament\Resources\TicketResource\RelationManagers;

use App\Models\User;
use App\Models\WorkType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class EstimatesRelationManager extends RelationManager
{
    protected static string $relationship = 'estimates';

    protected static ?string $title = 'Odhady práce';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('Realizátor')
                    ->options(
                        User::whereIn('role', ['admin', 'garant', 'realizator'])
                            ->pluck('name', 'id')
                    )
                    ->required()
                    ->searchable(),
                Forms\Components\Select::make('work_type_id')
                    ->label('Typ práce')
                    ->options(WorkType::where('is_active', true)->pluck('name', 'id'))
                    ->required()
                    ->searchable(),
                Forms\Components\TextInput::make('estimated_hours')
                    ->label('Odhadované hodiny')
                    ->numeric()
                    ->minValue(0.25)
                    ->step(0.25)
                    ->required(),
                Forms\Components\Textarea::make('note')
                    ->label('Poznámka')
                    ->rows(2),
                Forms\Components\Hidden::make('created_at')
                    ->default(now()),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Realizátor')
                    ->sortable(),
                Tables\Columns\TextColumn::make('workType.name')
                    ->label('Typ práce')
                    ->sortable(),
                Tables\Columns\TextColumn::make('estimated_hours')
                    ->label('Hodiny')
                    ->numeric(decimalPlaces: 2)
                    ->sortable()
                    ->summarize(Tables\Columns\Summarizers\Sum::make()->label('Celkem')),
                Tables\Columns\TextColumn::make('note')
                    ->label('Poznámka')
                    ->limit(50),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Vytvořeno')
                    ->dateTime('d.m.Y H:i'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Přidat odhad'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
