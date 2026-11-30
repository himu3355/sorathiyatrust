<?php

namespace App\Filament\Resources\ParichayImages;

use App\Filament\Resources\ParichayImages\Pages\CreateParichayImage;
use App\Filament\Resources\ParichayImages\Pages\EditParichayImage;
use App\Filament\Resources\ParichayImages\Pages\ListParichayImages;
use App\Filament\Support\BasePageImageResource;
use App\Models\PageImage;

class ParichayImageResource extends BasePageImageResource
{
    protected static ?string $slug = 'parichay-images';

    protected static ?string $navigationLabel = 'પરિચય (Parichay)';

    protected static ?string $modelLabel = 'પરિચય તસવીર';

    protected static ?string $pluralModelLabel = 'પરિચય તસવીરો';

    protected static ?int $navigationSort = 6;

    public static function getPageKey(): string
    {
        return PageImage::PAGE_PARICHAY;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListParichayImages::route('/'),
            'create' => CreateParichayImage::route('/create'),
            'edit' => EditParichayImage::route('/{record}/edit'),
        ];
    }
}
