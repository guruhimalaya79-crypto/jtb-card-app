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
                    ->label('Employee Code / 社員コード')
                    ->placeholder('Automatically generated when the employee is saved')
                    ->helperText('Automatically generated from Company Setting prefix. Example: JTB0001, FUJI0001.')
                    ->disabled()
                    ->dehydrated(false),

                Select::make('branch_id')
                    ->label('Branch / 支店')
                    ->relationship('branch', 'name_en')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->helperText('Select the branch or office where the employee works.'),

                TextInput::make('full_name_en')
                    ->label('Full Name EN / 氏名 EN')
                    ->required()
                    ->maxLength(255),

                TextInput::make('full_name_ja')
                    ->label('Full Name JA / 氏名 JA')
                    ->maxLength(255),

                TextInput::make('email')
                    ->label('Email / メール')
                    ->email()
                    ->maxLength(255),

                TextInput::make('phone')
                    ->label('Office Phone / 会社電話番号')
                    ->tel()
                    ->maxLength(255),

                TextInput::make('mobile_phone')
                    ->label('Mobile / WhatsApp / 携帯・WhatsApp')
                    ->tel()
                    ->maxLength(255),

                Select::make('department_id')
                    ->label('Department / 部門')
                    ->relationship('department', 'name_en')
                    ->searchable()
                    ->preload(),

                Select::make('position_id')
                    ->label('Position / 役職')
                    ->relationship('position', 'title_en')
                    ->searchable()
                    ->preload(),

                TextInput::make('display_title_en')
                    ->label('Display Title EN / 表示役職 EN')
                    ->maxLength(255)
                    ->helperText('Optional. Example: Sales Manager. If empty, the system can use Department + Position.'),

                TextInput::make('display_title_ja')
                    ->label('Display Title JA / 表示役職 JA')
                    ->maxLength(255)
                    ->helperText('Optional. Example: 営業マネージャー.'),

                Textarea::make('address')
                    ->label('Custom Office Address / 個別勤務先住所')
                    ->helperText('Optional. If empty, the public card can use the branch or company address.')
                    ->rows(3)
                    ->columnSpanFull(),

                FileUpload::make('profile_photo')
                    ->label('Profile Photo / プロフィール写真')
                    ->image()
                    ->disk('public')
                    ->directory('employee-photos')
                    ->visibility('public')
                    ->maxSize(2048),

                Toggle::make('is_active')
                    ->label('Active / 有効')
                    ->default(true),

                Placeholder::make('public_card_preview')
                    ->label('Public Card Preview / デジタル名刺プレビュー')
                    ->content(function ($record): HtmlString {
                        if (! $record || ! $record->exists || blank($record->public_slug)) {
                            return new HtmlString('<span class="text-sm text-gray-500">Preview is available after saving the employee.</span>');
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
                    ->label('QR Code / QRコード')
                    ->content(function ($record): HtmlString {
                        if (! $record || ! $record->exists || blank($record->public_slug)) {
                            return new HtmlString('<span class="text-sm text-gray-500">QR Code is available after saving the employee.</span>');
                        }

                        $qrCodeUrl = url('/c/' . $record->public_slug . '/qr-code');

                        return new HtmlString(
                            '<a href="' . e($qrCodeUrl) . '" target="_blank" class="text-primary-600 underline">'
                            . 'Open / Download QR Code'
                            . '</a>'
                        );
                    })
                    ->columnSpanFull(),
            ]);
    }
}
