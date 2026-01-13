<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketResource\Pages;
use App\Filament\Resources\TicketResource\RelationManagers;
use App\Models\ApprovalRequest;
use App\Models\Ticket;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationLabel = 'Tickety';

    protected static ?string $modelLabel = 'Ticket';

    protected static ?string $pluralModelLabel = 'Tickety';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Základní informace')
                    ->schema([
                        Forms\Components\TextInput::make('ticket_number')
                            ->label('Číslo ticketu')
                            ->disabled()
                            ->dehydrated(false)
                            ->visible(fn ($record) => $record !== null),
                        Forms\Components\Select::make('company_id')
                            ->label('Firma')
                            ->relationship('company', 'name')
                            ->required()
                            ->searchable(),
                        Forms\Components\TextInput::make('title')
                            ->label('Název')
                            ->required()
                            ->maxLength(90)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description')
                            ->label('Popis')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Stav a přiřazení')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'inquiry' => 'Poptávka',
                                'open' => 'Otevřený',
                                'on_hold' => 'Pozastavený',
                                'awaiting_approval' => 'Čeká na schválení',
                                'in_review' => 'Probíhá připomínkování',
                                'closed' => 'Uzavřený',
                            ])
                            ->required(),
                        Forms\Components\Select::make('assignee_id')
                            ->label('Garant')
                            ->options(
                                User::whereIn('role', ['admin', 'garant'])
                                    ->pluck('name', 'id')
                            )
                            ->searchable(),
                        Forms\Components\Select::make('created_by_user_id')
                            ->label('Vytvořil')
                            ->relationship('createdBy', 'name')
                            ->disabled()
                            ->dehydrated(false)
                            ->visible(fn ($record) => $record !== null),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Data')
                    ->schema([
                        Forms\Components\DateTimePicker::make('inquiry_date')
                            ->label('Datum poptávky')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\DateTimePicker::make('opened_date')
                            ->label('Datum otevření'),
                        Forms\Components\DateTimePicker::make('closed_date')
                            ->label('Datum uzavření'),
                    ])
                    ->columns(3)
                    ->visible(fn ($record) => $record !== null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ticket_number')
                    ->label('Číslo')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Název')
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->title),
                Tables\Columns\TextColumn::make('company.name')
                    ->label('Firma')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'inquiry' => 'gray',
                        'open' => 'info',
                        'on_hold' => 'warning',
                        'awaiting_approval' => 'purple',
                        'in_review' => 'orange',
                        'closed' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'inquiry' => 'Poptávka',
                        'open' => 'Otevřený',
                        'on_hold' => 'Pozastavený',
                        'awaiting_approval' => 'Čeká na schválení',
                        'in_review' => 'Probíhá připomínkování',
                        'closed' => 'Uzavřený',
                        default => $state,
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('assignee.name')
                    ->label('Garant')
                    ->sortable()
                    ->placeholder('Nepřiřazen'),
                Tables\Columns\TextColumn::make('estimates_sum_estimated_hours')
                    ->label('Odhad (h)')
                    ->sum('estimates', 'estimated_hours')
                    ->numeric(decimalPlaces: 1),
                Tables\Columns\TextColumn::make('inquiry_date')
                    ->label('Poptávka')
                    ->dateTime('d.m.Y')
                    ->sortable(),
            ])
            ->defaultSort('inquiry_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'inquiry' => 'Poptávka',
                        'open' => 'Otevřený',
                        'on_hold' => 'Pozastavený',
                        'awaiting_approval' => 'Čeká na schválení',
                        'in_review' => 'Probíhá připomínkování',
                        'closed' => 'Uzavřený',
                    ]),
                Tables\Filters\SelectFilter::make('company_id')
                    ->label('Firma')
                    ->relationship('company', 'name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('assignee_id')
                    ->label('Garant')
                    ->options(
                        User::whereIn('role', ['admin', 'garant'])
                            ->pluck('name', 'id')
                    ),
                Tables\Filters\Filter::make('unassigned')
                    ->label('Nepřiřazené')
                    ->query(fn ($query) => $query->whereNull('assignee_id')),
            ])
            ->actions([
                Tables\Actions\Action::make('take_over')
                    ->label('Převzít')
                    ->icon('heroicon-o-hand-raised')
                    ->color('success')
                    ->visible(fn ($record) => $record->status === 'inquiry' && $record->assignee_id === null)
                    ->requiresConfirmation()
                    ->modalHeading('Převzít poptávku')
                    ->modalDescription('Chcete převzít tuto poptávku jako garant?')
                    ->action(function (Ticket $record) {
                        $record->update([
                            'assignee_id' => auth()->id(),
                            'status' => 'open',
                            'opened_date' => now(),
                        ]);

                        Notification::make()
                            ->title('Poptávka převzata')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('send_for_approval')
                    ->label('Odeslat ke schválení')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('purple')
                    ->visible(fn ($record) => in_array($record->status, ['open', 'in_review']) && $record->estimates()->count() > 0)
                    ->requiresConfirmation()
                    ->modalHeading('Odeslat ke schválení')
                    ->modalDescription('Odeslat odhady klientovi ke schválení?')
                    ->action(function (Ticket $record) {
                        ApprovalRequest::create([
                            'ticket_id' => $record->id,
                            'requested_by_user_id' => auth()->id(),
                            'requested_at' => now(),
                        ]);

                        $record->update([
                            'status' => 'awaiting_approval',
                        ]);

                        Notification::make()
                            ->title('Odesláno ke schválení')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('close')
                    ->label('Uzavřít')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record->status === 'open')
                    ->requiresConfirmation()
                    ->modalHeading('Uzavřít ticket')
                    ->modalDescription('Opravdu chcete uzavřít tento ticket?')
                    ->action(function (Ticket $record) {
                        $record->update([
                            'status' => 'closed',
                            'closed_date' => now(),
                        ]);

                        Notification::make()
                            ->title('Ticket uzavřen')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('reopen')
                    ->label('Znovu otevřít')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->visible(fn ($record) => $record->status === 'closed')
                    ->requiresConfirmation()
                    ->action(function (Ticket $record) {
                        $record->update([
                            'status' => 'open',
                            'closed_date' => null,
                        ]);

                        Notification::make()
                            ->title('Ticket znovu otevřen')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ParticipantsRelationManager::class,
            RelationManagers\EstimatesRelationManager::class,
            RelationManagers\AttachmentsRelationManager::class,
            RelationManagers\CommentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'view' => Pages\ViewTicket::route('/{record}'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'inquiry')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
