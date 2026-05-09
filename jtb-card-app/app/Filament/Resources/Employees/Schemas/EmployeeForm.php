<?php

namespace App\Filament\Resources\Employees\Schemas;

use App\Models\Department;
use App\Models\Position;
use App\Services\EmployeeQrCodeService;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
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
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set, $old): void {
                        self::syncDisplayTitleEn(
                            get: $get,
                            set: $set,
                            previousDepartmentId: filled($old) ? (int) $old : null,
                        );
                    }),

                Select::make('position_id')
                    ->label('Position / 役職')
                    ->relationship('position', 'title_en')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set, $old): void {
                        self::syncDisplayTitleEn(
                            get: $get,
                            set: $set,
                            previousPositionId: filled($old) ? (int) $old : null,
                        );
                    }),

                TextInput::make('display_title_en')
                    ->label('Display Title EN / 表示役職 EN')
                    ->maxLength(255)
                    ->helperText('Auto-filled from Department + Position, for example Sales + Manager = Sales Manager. You can still edit it manually.'),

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

                Placeholder::make('qr_code_preview')
                    ->label('Public Card & QR Code / デジタル名刺・QRコード')
                    ->content(function ($record): HtmlString {
                        if (! $record || ! $record->exists || blank($record->public_slug)) {
                            return new HtmlString('<span class="text-sm text-gray-500">Public card URL and QR Code will be available after saving the employee. / デジタル名刺URLとQRコードは社員保存後に表示されます。</span>');
                        }

                        $qrCodeService = app(EmployeeQrCodeService::class);
                        $publicCardUrl = $qrCodeService->publicUrl($record);
                        $qrCodeSvg = $qrCodeService->svg($record, 180);
                        $qrCodeUrl = url('/c/' . $record->public_slug . '/qr-code');

                        return new HtmlString(
                            '<div class="space-y-4 rounded-xl border border-gray-200 bg-white p-4">'
                            . '<div class="flex flex-col gap-4 md:flex-row md:items-start">'
                            . '<div class="inline-flex rounded-xl border border-gray-200 bg-white p-3 shadow-sm">'
                            . $qrCodeSvg
                            . '</div>'
                            . '<div class="space-y-3 text-sm">'
                            . '<div class="font-semibold text-gray-900">Public Card URL / デジタル名刺URL</div>'
                            . '<div class="break-all text-gray-700">' . e($publicCardUrl) . '</div>'
                            . '<div class="text-gray-500">QR Code contains the public card URL only. / QRコードには公開カードURLのみが含まれます。</div>'
                            . '<div class="flex flex-wrap gap-2 pt-2">'
                            . '<a href="' . e($publicCardUrl) . '" target="_blank" class="inline-flex items-center rounded-lg border border-gray-300 px-3 py-2 font-semibold text-gray-700">'
                            . 'Open Public Card / デジタル名刺を開く'
                            . '</a>'
                            . '<a href="' . e($qrCodeUrl) . '" target="_blank" class="inline-flex items-center rounded-lg bg-primary-600 px-3 py-2 font-semibold text-white">'
                            . 'Download QR Code / QRコードをダウンロード'
                            . '</a>'
                            . '</div>'
                            . '</div>'
                            . '</div>'
                            . '</div>'
                        );
                    })
                    ->columnSpanFull(),
            ]);
    }

    private static function syncDisplayTitleEn(
        Get $get,
        Set $set,
        ?int $previousDepartmentId = null,
        ?int $previousPositionId = null,
    ): void {
        $departmentId = filled($get('department_id')) ? (int) $get('department_id') : null;
        $positionId = filled($get('position_id')) ? (int) $get('position_id') : null;

        $newTitle = self::makeDisplayTitleEn($departmentId, $positionId);

        if (blank($newTitle)) {
            return;
        }

        $currentTitle = self::cleanTitlePart($get('display_title_en'));

        $generatedTitlesThatCanBeReplaced = array_filter(array_unique([
            self::makeDisplayTitleEn($previousDepartmentId ?? $departmentId, $previousPositionId ?? $positionId),
            self::makeDisplayTitleEn($departmentId, null),
            self::makeDisplayTitleEn(null, $positionId),
            self::makeDisplayTitleEn($previousDepartmentId, null),
            self::makeDisplayTitleEn(null, $previousPositionId),
        ]));

        if (
            blank($currentTitle)
            || in_array($currentTitle, $generatedTitlesThatCanBeReplaced, true)
        ) {
            $set('display_title_en', $newTitle);
        }
    }

    private static function makeDisplayTitleEn($departmentId, $positionId): ?string
    {
        $departmentName = filled($departmentId)
            ? Department::query()->whereKey($departmentId)->value('name_en')
            : null;

        $positionTitle = filled($positionId)
            ? Position::query()->whereKey($positionId)->value('title_en')
            : null;

        $departmentName = self::cleanTitlePart($departmentName);
        $positionTitle = self::cleanTitlePart($positionTitle);

        if (blank($departmentName) && blank($positionTitle)) {
            return null;
        }

        if (blank($departmentName)) {
            return $positionTitle;
        }

        if (blank($positionTitle)) {
            return $departmentName;
        }

        if (stripos($positionTitle, $departmentName) !== false) {
            return $positionTitle;
        }

        return trim($departmentName . ' ' . $positionTitle);
    }

    private static function cleanTitlePart(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : preg_replace('/\s+/', ' ', $value);
    }
}
