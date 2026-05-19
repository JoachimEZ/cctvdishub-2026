<?php

namespace App\Filament\Admin\Resources\CctvResource\Pages;

use App\Filament\Admin\Resources\CctvResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCctv extends EditRecord
{
    protected static string $resource = CctvResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
