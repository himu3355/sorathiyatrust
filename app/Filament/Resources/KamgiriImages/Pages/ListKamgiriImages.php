<?php

namespace App\Filament\Resources\KamgiriImages\Pages;

use App\Filament\Resources\KamgiriImages\KamgiriImageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKamgiriImages extends ListRecords
{
    protected static string $resource = KamgiriImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('નવી કામગીરી તસવીર ઉમેરો (Add Image)'),
        ];
    }
}
