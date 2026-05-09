<?php

namespace App\Filament\Resources\Departments\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DepartmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name_en')
                    ->label('Nama Divisi / Departemen English')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Contoh: Sales, Finance, HR, Academic, Marketing.'),

                TextInput::make('name_ja')
                    ->label('Nama Divisi / Departemen Jepang')
                    ->maxLength(255)
                    ->helperText('Contoh: 営業, 財務, 人事, 教務.'),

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
