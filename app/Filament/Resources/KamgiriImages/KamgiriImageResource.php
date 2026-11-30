<?php

namespace App\Filament\Resources\KamgiriImages;

use App\Filament\Resources\KamgiriImages\Pages\CreateKamgiriImage;
use App\Filament\Resources\KamgiriImages\Pages\EditKamgiriImage;
use App\Filament\Resources\KamgiriImages\Pages\ListKamgiriImages;
use App\Filament\Support\BasePageImageResource;
use App\Models\PageImage;

class KamgiriImageResource extends BasePageImageResource
{
    protected static ?string $slug = 'kamgiri-images';

    protected static ?string $navigationLabel = 'કામગીરી (Kamgiri)';

    protected static ?string $modelLabel = 'કામગીરી તસવીર';

    protected static ?string $pluralModelLabel = 'કામગીરી તસવીરો';

    protected static ?int $navigationSort = 5;

    public static function getPageKey(): string
    {
        return PageImage::PAGE_KAMGIRI;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKamgiriImages::route('/'),
            'create' => CreateKamgiriImage::route('/create'),
            'edit' => EditKamgiriImage::route('/{record}/edit'),
        ];
    }
}
