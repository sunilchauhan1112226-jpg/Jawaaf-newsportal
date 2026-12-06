<?php

namespace App\Filament\Resources\Advertises\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;


class AdvertiseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
               Section::make('Advertise Details')
               ->columnSpanFull()
               ->columns(2)
->schema([
     TextInput::make('company_name')
                    ->required(),
                TextInput::make('contact')
                    ->required(),
                FileUpload::make('banner')
                ->disk('public')
               ->visibility('public')
                    ->default(null),
                TextInput::make('expire_date')
                    ->required(),
                TextInput::make('redirect_link')
                    ->required(),
]),
            ]);
    }
}
