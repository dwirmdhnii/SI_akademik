<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DosenResource\Pages;
use App\Models\Dosen;
use Filament\Forms\Form; // <-- WAJIB INI
use Filament\Forms\Components\TextInput; // Agar TextInput tidak error
use Filament\Resources\Resource;
use Filament\Tables\Table; 
use Filament\Tables;

class DosenResource extends Resource
{
    protected static ?string $model = Dosen::class;

    // In App\Filament\Resources\DosenResource.php

    public static function getNavigationIcon(): string | \Illuminate\Contracts\Support\Htmlable | null
    {
        return 'heroicon-o-user';
    }

    // Form untuk create/edit

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
                TextInput::make('nip')
                    ->label('NIP')
                    ->required(),
                TextInput::make('nama')
                    ->label('Nama')
                    ->required(),
                TextInput::make('alamat')
                    ->label('Alamat')
                    ->required(),
                TextInput::make('nohp')
                    ->label('No HP')
                    ->required(),
            ]);
    }

    // Table untuk listing
    public static function table(\Filament\Tables\Table $table): \Filament\Tables\Table
    {
    return $table
        ->columns([
            \Filament\Tables\Columns\TextColumn::make('nip')->label('NIP')->sortable()->searchable(),
            \Filament\Tables\Columns\TextColumn::make('nama')->label('Nama')->sortable()->searchable(),
            \Filament\Tables\Columns\TextColumn::make('alamat')->label('Alamat'),
            \Filament\Tables\Columns\TextColumn::make('nohp')->label('No HP'),
        ])
        ->actions([
            \Filament\Tables\Actions\EditAction::make(),
        ])
        ->bulkActions([
            \Filament\Tables\Actions\DeleteBulkAction::make(), // Coba tanpa BulkActionGroup jika masih dicoret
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
            'index' => Pages\ListDosens::route('/'),
            'create' => Pages\CreateDosen::route('/create'),
            'edit' => Pages\EditDosen::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['nip', 'nama'];
    }
}
