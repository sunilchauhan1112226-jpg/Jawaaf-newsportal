<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section; // <-- Added this missing import!
use Filament\Schemas\Schema;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Article Details')
                    ->columnSpanFull() // The main container spans the full page width
                    ->columns(3)       // Divide the container internally into 3 columns
                    ->schema([
                        TextInput::make('title')
                            ->required(),

                        TextInput::make('slug')
                            ->required(),

                        Select::make('categories') // 1. Must be plural to match the relationship method
                            ->relationship('categories', 'title') // 2. Points to your BelongsToMany relation
                            ->multiple() // 3. REQUIRED for many-to-many relationships
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('title')
                                    ->required(),
                                TextInput::make('slug')
                                    ->required(),
                                Textarea::make('meta_dep')
                                    ->required()
                                    ->columnSpanFull(),
                                TextInput::make('meta_title')
                                    ->required(),
                            ])
                            ->editOptionForm([
                                TextInput::make('title')
                                    ->required(),
                                TextInput::make('slug')
                                    ->required(),
                                Textarea::make('meta_dep')
                                    ->required()
                                    ->columnSpanFull(),
                                TextInput::make('meta_title')
                                    ->required(),
                            ]),


                        Select::make('author_id')
                            ->relationship('author', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->required(),
                                FileUpload::make('image')
                                    ->image(),
                            ])

                            ->editOptionForm([
                                TextInput::make('name')
                                    ->required(),
                                FileUpload::make('image')
                                    ->image(),
                            ]),

                        FileUpload::make('image')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->columnSpanFull(), // This forces the image to drop down and occupy the whole 2nd row
                    ]),

                Section::make('Content')
                    ->schema([
                        RichEditor::make('content')
                            ->required()
                            ->columnSpanFull(),

                    ])->columnSpanFull(),

                Section::make('SEO')
                    ->columnSpanFull()
                    ->columns(1)
                    ->schema([

                        TextInput::make('meta_title')
                            ->required(),

                        Textarea::make('meta_description')
                            ->required()
                            ->columnSpanFull(),
                    ])
            ]);
    }
}
