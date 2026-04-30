<?php

namespace App\Filament\Resources\KRSResource\Pages;

use App\Filament\Resources\KRSResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKRS extends ListRecords
{
    protected static string $resource = KRSResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
