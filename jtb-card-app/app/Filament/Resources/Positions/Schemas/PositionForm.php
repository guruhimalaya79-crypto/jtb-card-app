<?php

namespace App\Filament\Resources\Positions\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PositionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title_en')
                    ->label('Position Name EN / 役職名 EN')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Use general role or level. Example: Manager, Assistant Manager, Staff, Supervisor, Director.'),

                TextInput::make('title_ja')
                    ->label('Position Name JA / 役職名 JA')
                    ->maxLength(255)
                    ->helperText('Example: マネージャー, アシスタントマネージャー, スタッフ.'),

                Textarea::make('description')
                    ->label('Description / 説明')
                    ->rows(3)
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label('Active / 有効')
                    ->default(true),
            ]);
    }
}
