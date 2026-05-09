<?php

namespace App\Filament\Resources\Employees\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('employee_code')
                    ->label('Kode Employee')
                    ->placeholder('Otomatis dibuat saat pegawai disimpan')
                    ->helperText('Otomatis dibuat berdasarkan prefix di Company Setting. Contoh: JTB0001, FUJI0001.')
                    ->disabled()
                    ->dehydrated(false),

                Select::make('branch_id')
                    ->label('Kantor Cabang')
                    ->relationship('branch', 'name_en')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->helperText('Pilih kantor/cabang tempat pegawai bekerja.'),

                TextInput::make('full_name_en')
                    ->label('Nama Lengkap English / Romaji')
                    ->required()
                    ->maxLength(255),

                TextInput::make('full_name_ja')
                    ->label('Nama Jepang')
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
                    ->label('HP / WhatsApp')
                    ->tel()
                    ->maxLength(255),

                Select::make('department_id')
                    ->label('Departemen / Divisi')
                    ->relationship('department', 'name_en')
                    ->searchable()
                    ->preload(),

                Select::make('position_id')
                    ->label('Jabatan / Level')
                    ->relationship('position', 'title_en')
                    ->searchable()
                    ->preload(),

                TextInput::make('display_title_en')
                    ->label('Display Title English')
                    ->maxLength(255)
                    ->helperText('Opsional. Contoh: Sales Manager. Jika kosong, nanti bisa dibentuk dari Departemen + Jabatan.'),

                TextInput::make('display_title_ja')
                    ->label('Display Title Jepang')
                    ->maxLength(255)
                    ->helperText('Opsional. Contoh: 営業マネージャー.'),

                Textarea::make('address')
                    ->label('Alamat Kantor Khusus Pegawai')
                    ->helperText('Opsional. Jika kosong, public card nanti dapat memakai alamat cabang/perusahaan.')
                    ->rows(3)
                    ->columnSpanFull(),

                FileUpload::make('profile_photo')
                    ->label('Foto Profil')
                    ->image()
                    ->disk('public')
                    ->directory('employee-photos')
                    ->visibility('public')
                    ->maxSize(2048),

                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),

                Placeholder::make('public_card_preview')
                    ->label('Preview Public Card')
                    ->content(function ($record): HtmlString {
                        if (! $record || ! $record->exists || blank($record->public_slug)) {
                            return new HtmlString('<span class="text-sm text-gray-500">Preview tersedia setelah pegawai disimpan.</span>');
                        }

                        $publicCardUrl = url('/c/' . $record->public_slug);

                        return new HtmlString(
                            '<a href="' . e($publicCardUrl) . '" target="_blank" class="text-primary-600 underline">'
                            . e($publicCardUrl)
                            . '</a>'
                        );
                    })
                    ->columnSpanFull(),

                Placeholder::make('qr_code_download')
                    ->label('QR Code')
                    ->content(function ($record): HtmlString {
                        if (! $record || ! $record->exists || blank($record->public_slug)) {
                            return new HtmlString('<span class="text-sm text-gray-500">QR Code tersedia setelah pegawai disimpan.</span>');
                        }

                        $qrCodeUrl = url('/c/' . $record->public_slug . '/qr-code');

                        return new HtmlString(
                            '<a href="' . e($qrCodeUrl) . '" target="_blank" class="text-primary-600 underline">'
                            . 'Buka / Download QR Code'
                            . '</a>'
                        );
                    })
                    ->columnSpanFull(),
            ]);
    }
}
