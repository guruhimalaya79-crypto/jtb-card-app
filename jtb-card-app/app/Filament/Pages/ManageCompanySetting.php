<?php

namespace App\Filament\Pages;

use App\Models\CompanySetting as CompanySettingModel;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Form as FormComponent;
use Filament\Schemas\Schema;

class ManageCompanySetting extends Page
{
    protected string $view = 'filament.pages.manage-company-setting';

    protected static ?string $title = 'Company Setting / 会社設定';

    protected static ?string $navigationLabel = 'Company Setting / 会社設定';

    protected static string | \UnitEnum | null $navigationGroup = 'Settings / 設定';

    protected static ?string $slug = 'company-setting';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->getRecord()?->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormComponent::make([
                    TextInput::make('company_name_en')
                        ->label('Company Name EN / 会社名 EN')
                        ->required()
                        ->maxLength(150),

                    TextInput::make('company_name_ja')
                        ->label('Company Name JA / 会社名 JA')
                        ->maxLength(150),

                    FileUpload::make('logo')
                        ->label('Company Logo / 会社ロゴ')
                        ->image()
                        ->disk('public')
                        ->directory('company/logos')
                        ->visibility('public')
                        ->maxSize(2048)
                        ->imagePreviewHeight('120')
                        ->downloadable()
                        ->openable()
                        ->helperText('Upload PNG, JPG, JPEG, or WebP logo. Maximum size: 2 MB.'),

                    Textarea::make('address_en')
                        ->label('Company Address EN / 会社住所 EN')
                        ->required()
                        ->rows(3),

                    Textarea::make('address_ja')
                        ->label('Company Address JA / 会社住所 JA')
                        ->rows(3),

                    TextInput::make('phone')
                        ->label('Company Phone / 会社電話番号')
                        ->maxLength(50),

                    TextInput::make('email_general')
                        ->label('General Email / 代表メール')
                        ->email()
                        ->maxLength(150),

                    TextInput::make('website')
                        ->label('Website / ウェブサイト')
                        ->url()
                        ->maxLength(255)
                        ->helperText('Example: https://www.example.com'),

                    TextInput::make('google_maps_url')
                        ->label('Google Maps URL / GoogleマップURL')
                        ->url()
                        ->maxLength(2048)
                        ->helperText('Optional. Use the company or main office Google Maps link.'),

                    TextInput::make('employee_code_prefix')
                        ->label('Employee Code Prefix / 社員コード接頭辞')
                        ->required()
                        ->maxLength(20)
                        ->helperText('Used to generate employee codes. Example: JTB, FUJI, BALI.')
                        ->formatStateUsing(fn ($state) => strtoupper((string) $state))
                        ->dehydrateStateUsing(fn ($state) => strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $state) ?: 'JTB')),
                ])
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Save Setting / 保存')
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                        ]),
                    ]),
            ])
            ->record($this->getRecord())
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $record = $this->getRecord();

        if (! $record) {
            $record = new CompanySettingModel();
        }

        $record->fill($data);
        $record->save();

        if ($record->wasRecentlyCreated) {
            $this->form->record($record)->saveRelationships();
        }

        $this->form->fill($record->fresh()->attributesToArray());

        Notification::make()
            ->success()
            ->title('Company setting saved / 会社設定を保存しました')
            ->send();
    }

    public function getRecord(): ?CompanySettingModel
    {
        return CompanySettingModel::current();
    }
}
