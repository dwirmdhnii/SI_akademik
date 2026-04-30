<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Mahasiswa;
use Filament\Resources\Form;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\MahasiswaResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\MahasiswaResource\RelationManagers;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Select;

class MahasiswaResource extends Resource
{
    protected static ?string $model = Mahasiswa::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Form $form): Form
    {
        return $form
            ->schema( [
    Card::make()
    ->schema([
        TextInput::make('NIM')->required(),
        TextInput::make('Nama')->required(),
        TextInput::make('Alamat')->required(),
        TextInput::make('Nohp')->required(),
        TextInput::make('Semester')->required(),
        Select::make('id_Gol')->options([
            '1'=>'A',
            '2'=>'B',
            '3'=>'C',
            '4'=>'D',
            '5'=>'E',
            '6'=>'F'
        ])
    ])
    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('NIM'),
                TextColumn::make('Nama'),
                TextColumn::make('Alamat'),
                TextColumn::make('Nohp'),
                TextColumn::make('Semester'),
                TextColumn::make('id_Gol')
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
            //
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMahasiswas::route('/'),
            'create' => Pages\CreateMahasiswa::route('/create'),
            'edit' => Pages\EditMahasiswa::route('/{record}/edit'),
        ];
    }    

    public static function getGloballySearchableAttributes(): array
{
    return ['NIM', 'Nama'];
}

}
