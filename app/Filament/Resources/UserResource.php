<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Uživatelé';

    protected static ?string $modelLabel = 'Uživatel';

    protected static ?string $pluralModelLabel = 'Uživatelé';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('name')
                ->label('Jméno')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('email')
                ->label('Email')
                ->email()
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('password')
                ->label('Heslo')
                ->password()
                ->required(fn (string $context): bool => $context === 'create')
                ->dehydrated(fn ($state) => filled($state))
                ->maxLength(255),
            Forms\Components\Select::make('role')
                ->label('Role')
                ->options([
                    'client' => 'Klient',
                    'garant' => 'Garant',
                    'realizator' => 'Realizátor',
                    'admin' => 'Admin',
                ])
                ->required()
                ->reactive(),
            Forms\Components\TextInput::make('phone')
                ->label('Telefon')
                ->tel()
                ->maxLength(50),
            Forms\Components\Select::make('company_id')
                ->label('Firma')
                ->relationship('company', 'name')
                ->visible(fn (Forms\Get $get) => $get('role') === 'client')
                ->required(fn (Forms\Get $get) => $get('role') === 'client'),
            Forms\Components\Toggle::make('is_active')
                ->label('Aktivní')
                ->default(true)
                ->required(),
        ]);
}

   public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('id')
                ->label('ID')
                ->sortable(),
            Tables\Columns\TextColumn::make('name')
                ->label('Jméno')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('email')
                ->label('Email')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('role')
                ->label('Role')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'client' => 'info',
                    'garant' => 'success',
                    'realizator' => 'warning',
                    'admin' => 'danger',
                    default => 'gray',
                })
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    'client' => 'Klient',
                    'garant' => 'Garant',
                    'realizator' => 'Realizátor',
                    'admin' => 'Admin',
                    default => $state,
                })
                ->sortable(),
            Tables\Columns\TextColumn::make('company.name')
                ->label('Firma')
                ->sortable(),
            Tables\Columns\IconColumn::make('is_active')
                ->label('Aktivní')
                ->boolean()
                ->sortable(),
            Tables\Columns\TextColumn::make('created_at')
                ->label('Vytvořeno')
                ->dateTime('d.m.Y H:i')
                ->sortable(),
        ])
        ->filters([
            //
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
