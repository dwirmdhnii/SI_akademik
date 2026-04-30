<?php

namespace App\Filament\Resources\KRSResource\Pages;

use App\Filament\Resources\KRSResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKRS extends EditRecord
{
    protected static string $resource = KRSResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
