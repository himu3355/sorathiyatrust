<?php

namespace App\Filament\Support;

use Filament\Resources\Pages\CreateRecord;

abstract class BaseCreatePageImage extends CreateRecord
{
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        /** @var class-string<BasePageImageResource> $resource */
        $resource = static::getResource();
        $data['page'] = $resource::getPageKey();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
