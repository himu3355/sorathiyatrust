<?php

namespace App\Filament\Support;

use App\Models\PageImage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

abstract class BasePageImageResource extends Resource
{
    protected static ?string $model = PageImage::class;

    protected static BackedEnum|string|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static UnitEnum|string|null $navigationGroup = 'Content Management';

    abstract public static function getPageKey(): string;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('page', static::getPageKey());
    }

    public static function form(Schema $schema): Schema
    {
        return PageImageForm::configure($schema, static::getPageKey());
    }

    public static function table(Table $table): Table
    {
        return PageImagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }
}
