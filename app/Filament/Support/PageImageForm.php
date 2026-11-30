<?php

namespace App\Filament\Support;

use App\Models\PageImage;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PageImageForm
{
    public static function configure(Schema $schema, string $page): Schema
    {
        return $schema
            ->components([
                Section::make('📷 તસવીર અપલોડ અને ક્રમ (Image & Sequence)')
                    ->schema([
                        FileUpload::make('image_path')
                            ->label('તસવીર (Image)')
                            ->image()
                            ->disk('public')
                            ->directory("pages/{$page}")
                            ->acceptedFileTypes(['image/webp', 'image/jpeg', 'image/png'])
                            ->maxSize(10240)
                            ->required()
                            ->helperText('એક સમયે એક તસવીર અપલોડ કરો (.webp, .jpg, .png). વેબસાઈટ પર ઝડપી લોડિંગ માટે .webp ફોર્મેટ ઉત્તમ છે.')
                            ->columnSpanFull(),
                        TextInput::make('sort_order')
                            ->label('ક્રમાંક (Sequence)')
                            ->numeric()
                            ->minValue(0)
                            ->default(fn (): int => (int) (PageImage::ofPage($page)->max('sort_order') ?? 0) + 1)
                            ->required()
                            ->helperText('આ ક્રમ મુજબ ફ્રન્ટએન્ડ પર તસવીરો એક પછી એક દેખાશે.'),
                        Toggle::make('is_active')
                            ->label('સક્રિય સ્થિતિ (Active Status)')
                            ->default(true)
                            ->required(),
                    ])->columns(2),
            ]);
    }
}
