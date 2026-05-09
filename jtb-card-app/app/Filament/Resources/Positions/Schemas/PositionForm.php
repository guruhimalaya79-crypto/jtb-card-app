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
                    ->label('Nama Jabatan / Level English')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Gunakan level/peran umum. Contoh: Manager, Assistant Manager, Staff, Supervisor, Director.'),

                TextInput::make('title_ja')
                    ->label('Nama Jabatan / Level Jepang')
                    ->maxLength(255)
                    ->helperText('Contoh: マネージャー, アシスタントマネージャー, スタッフ.'),

                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }
}
