<?php

namespace App\Filament\Support;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

abstract class BaseEditPageImage extends EditRecord
{
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
