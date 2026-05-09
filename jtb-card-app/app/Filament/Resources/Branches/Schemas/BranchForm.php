<?php

namespace App\Filament\Resources\Branches\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BranchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('branch_code')
                    ->label('Branch Code / 支店コード')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true)
                    ->helperText('Example: JTB-BALI, DPS-AYN, SGR, BSD.'),

                TextInput::make('name_en')
                    ->label('Branch Name EN / 支店名 EN')
                    ->required()
                    ->maxLength(255),

                TextInput::make('name_ja')
                    ->label('Branch Name JA / 支店名 JA')
                    ->maxLength(255),

                Textarea::make('address_en')
                    ->label('Branch Address EN / 支店住所 EN')
                    ->rows(3)
                    ->columnSpanFull(),

                Textarea::make('address_ja')
                    ->label('Branch Address JA / 支店住所 JA')
                    ->rows(3)
                    ->columnSpanFull(),

                TextInput::make('phone')
                    ->label('Branch Phone / 支店電話番号')
                    ->tel()
                    ->maxLength(255),

                TextInput::make('email')
                    ->label('Branch Email / 支店メール')
                    ->email()
                    ->maxLength(255),

                TextInput::make('google_maps_url')
                    ->label('Google Maps URL / GoogleマップURL')
                    ->url()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Toggle::make('is_head_office')
                    ->label('Head Office / 本社')
                    ->default(false),

                Toggle::make('is_active')
                    ->label('Active / 有効')
                    ->default(true),
            ]);
    }
}
