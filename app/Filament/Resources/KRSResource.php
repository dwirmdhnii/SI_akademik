<?php

namespace App\Filament\Resources;

use App\Models\KRS;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Form;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\KRSResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\KRSResource\RelationManagers;

class KRSResource extends Resource
{
    protected static ?string $model = KRS::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('NIM')
                ->label('Mahasiswa')
                ->relationship('mahasiswa', 'Nama') 
                ->required(),
                Select::make('Kode_mk')
                ->label('Mata Kuliah')
                ->relationship('matakuliah', 'Nama_mk') 
                ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('mahasiswa.NIM')
                    ->label('NIM'),
                Tables\Columns\TextColumn::make('matakuliah.Kode_mk')
                    ->label('Kode MK'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
    
    public static function getRelations(): array
    {
        return [
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKRS::route('/'),
            'create' => Pages\CreateKRS::route('/create'),
            'edit' => Pages\EditKRS::route('/{record}/edit'),
        ];
    }    
}
