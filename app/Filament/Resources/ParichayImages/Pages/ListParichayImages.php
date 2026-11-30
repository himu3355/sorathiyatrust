<?php

namespace App\Filament\Resources\ParichayImages\Pages;

use App\Filament\Resources\ParichayImages\ParichayImageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListParichayImages extends ListRecords
{
    protected static string $resource = ParichayImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('નવી પરિચય તસવીર ઉમેરો (Add Image)'),
        ];
    }
}
