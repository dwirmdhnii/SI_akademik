<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Jadwal;
use Filament\Resources\Form;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\JadwalResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\JadwalResource\RelationManagers;

class JadwalResource extends Resource
{
    protected static ?string $model = Jadwal::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('Kode_mk')
                ->label('Mata Kuliah')
                ->relationship('matakuliah', 'Nama_mk')
                ->required(),
    
            Forms\Components\Select::make('id_ruang')
                ->label('Ruang')
                ->relationship('ruang', 'nama_ruang')
                ->required(),
    
            Forms\Components\Select::make('id_Gol')
                ->label('Golongan')
                ->relationship('golongan', 'nama_Gol')
                ->required(),
    
            Forms\Components\TextInput::make('hari')
                ->label('Hari')
                ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('hari'),
                Tables\Columns\TextColumn::make('matakuliah.Nama_mk')
                    ->label('Mata Kuliah'),
                Tables\Columns\TextColumn::make('ruang.nama_ruang')
                    ->label('Ruang'),
                Tables\Columns\TextColumn::make('golongan.nama_Gol')
                    ->label('Golongan'),
            ])
            ->filters([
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
            'index' => Pages\ListJadwals::route('/'),
            'create' => Pages\CreateJadwal::route('/create'),
            'edit' => Pages\EditJadwal::route('/{record}/edit'),
        ];
    }    
}
