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
                    ->label('Department Name EN / 部門名 EN')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Example: Sales, Finance, HR, Academic, Marketing.'),

                TextInput::make('name_ja')
                    ->label('Department Name JA / 部門名 JA')
                    ->maxLength(255)
                    ->helperText('Example: 営業, 財務, 人事, 教務.'),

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
