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
                    ->label('Kode Cabang')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true)
                    ->helperText('Contoh: JTB-BALI, DPS-AYN, SGR, BSD.'),

                TextInput::make('name_en')
                    ->label('Nama Cabang English')
                    ->required()
                    ->maxLength(255),

                TextInput::make('name_ja')
                    ->label('Nama Cabang Jepang')
                    ->maxLength(255),

                Textarea::make('address_en')
                    ->label('Alamat English')
                    ->rows(3)
                    ->columnSpanFull(),

                Textarea::make('address_ja')
                    ->label('Alamat Jepang')
                    ->rows(3)
                    ->columnSpanFull(),

                TextInput::make('phone')
                    ->label('Telepon Cabang')
                    ->tel()
                    ->maxLength(255),

                TextInput::make('email')
                    ->label('Email Cabang')
                    ->email()
                    ->maxLength(255),

                TextInput::make('google_maps_url')
                    ->label('Google Maps URL')
                    ->url()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Toggle::make('is_head_office')
                    ->label('Kantor Pusat / Utama')
                    ->default(false),

                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }
}
