<?php

namespace App\Filament\Resources\Employees\Schemas;

use App\Models\Employee;
use App\Services\EmployeeQrCodeService;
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

                Placeholder::make('qr_code_preview')
                    ->label('QR Code Public Card')
                    ->content(function (?Employee $record): HtmlString {
                        if (! $record || blank($record->public_slug)) {
                            return new HtmlString(
                                '<span style="color:#6b7280;">QR Code akan muncul setelah data employee disimpan.</span>'
                            );
                        }

                        $qrCodeService = app(EmployeeQrCodeService::class);

                        $publicUrl = e($qrCodeService->publicUrl($record));
                        $qrCodeSvg = $qrCodeService->svg($record, 180)->toHtml();

                        return new HtmlString(<<<HTML
<div style="display:flex; flex-direction:column; gap:10px;">
    <div style="display:inline-block; width:max-content; padding:12px; background:#ffffff; border:1px solid #e5e7eb; border-radius:16px;">
        {$qrCodeSvg}
    </div>

    <div style="font-size:12px; color:#6b7280; word-break:break-all;">
        <a href="{$publicUrl}" target="_blank" rel="noopener noreferrer">
            {$publicUrl}
        </a>
    </div>
</div>
HTML);
                    })
                    ->columnSpanFull(),

                Placeholder::make('qr_code_download')
                    ->label('Download QR Code')
                    ->content(function (?Employee $record): HtmlString {
                        if (! $record) {
                            return new HtmlString(
                                '<span style="color:#6b7280;">Simpan data employee terlebih dahulu untuk download QR Code.</span>'
                            );
                        }

                        if (blank($record->public_slug)) {
                            return new HtmlString(
                                '<span style="color:#6b7280;">Public slug belum tersedia.</span>'
                            );
                        }

                        if (! $record->is_active) {
                            return new HtmlString(
                                '<span style="color:#6b7280;">Employee nonaktif. QR Code normal tidak dapat didownload.</span>'
                            );
                        }

                        $downloadUrl = route('public-card.qr-code.download', [
                            'publicSlug' => $record->public_slug,
                        ]);

                        return new HtmlString(<<<HTML
<div style="display:flex; flex-direction:column; gap:10px;">
    <a
        href="{$downloadUrl}"
        target="_blank"
        rel="noopener noreferrer"
        style="display:inline-flex; width:max-content; align-items:center; gap:8px; padding:10px 14px; background:#2563eb; color:#ffffff; text-decoration:none; border-radius:10px; font-size:14px; font-weight:600;"
    >
        Download QR Code SVG
    </a>

    <div style="font-size:12px; color:#6b7280;">
        File download akan berisi QR Code untuk membuka public card employee ini.
    </div>
</div>
HTML);
                    })
                    ->columnSpanFull(),
            ]);
    }
}
