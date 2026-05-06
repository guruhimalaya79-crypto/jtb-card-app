<?php

namespace App\Filament\Resources\Employees\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('employee_code')
                    ->label('Kode Employee')
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),

                TextInput::make('full_name_en')
                    ->label('Nama Lengkap English')
                    ->required()
                    ->maxLength(255),

                TextInput::make('full_name_ja')
                    ->label('Nama Lengkap Jepang')
                    ->maxLength(255),

                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->maxLength(255),

                TextInput::make('phone')
                    ->label('Telepon Kantor')
                    ->tel()
                    ->maxLength(255),

                TextInput::make('mobile_phone')
                    ->label('Mobile Phone')
                    ->tel()
                    ->maxLength(255),

                Select::make('department_id')
                    ->label('Department')
                    ->relationship(
                        name: 'department',
                        titleAttribute: 'name_en',
                    )
                    ->searchable()
                    ->preload()
                    ->native(false),

                Select::make('position_id')
                    ->label('Position')
                    ->relationship(
                        name: 'position',
                        titleAttribute: 'title_en',
                    )
                    ->searchable()
                    ->preload()
                    ->native(false),

                Textarea::make('address')
                    ->label('Alamat')
                    ->rows(3)
                    ->columnSpanFull(),

                FileUpload::make('profile_photo')
                    ->label('Foto Profil')
                    ->image()
                    ->disk('public')
                    ->directory('employees/profile-photos')
                    ->visibility('public')
                    ->maxSize(2048),

                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }
}
