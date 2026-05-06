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

    protected static ?string $title = 'Pengaturan Perusahaan';

    protected static ?string $navigationLabel = 'Pengaturan Perusahaan';

    protected static string | \UnitEnum | null $navigationGroup = 'Pengaturan';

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
                        ->label('Nama Perusahaan (English)')
                        ->required()
                        ->maxLength(150),

                    TextInput::make('company_name_ja')
                        ->label('Nama Perusahaan (Jepang)')
                        ->maxLength(150),

                    FileUpload::make('logo')
                        ->label('Logo Perusahaan')
                        ->image()
                        ->disk('public')
                        ->directory('company/logos')
                        ->visibility('public')
                        ->maxSize(2048)
                        ->imagePreviewHeight('120')
                        ->downloadable()
                        ->openable()
                        ->helperText('Upload logo PNG, JPG, JPEG, atau WebP. Maksimal 2 MB.'),

                    Textarea::make('address_en')
                        ->label('Alamat Kantor (English)')
                        ->required()
                        ->rows(3),

                    Textarea::make('address_ja')
                        ->label('Alamat Kantor (Jepang)')
                        ->rows(3),

                    TextInput::make('phone')
                        ->label('Telepon Kantor')
                        ->maxLength(50),

                    TextInput::make('email_general')
                        ->label('Email Umum')
                        ->email()
                        ->maxLength(150),

                    TextInput::make('website')
                        ->label('Website')
                        ->url()
                        ->maxLength(255)
                        ->helperText('Contoh: https://www.example.com'),

                    TextInput::make('google_maps_url')
                        ->label('Google Maps URL')
                        ->url()
                        ->maxLength(2048)
                        ->helperText('Opsional. Isi link Google Maps kantor jika sudah tersedia.'),
                ])
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Simpan Pengaturan')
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
            ->title('Pengaturan perusahaan berhasil disimpan')
            ->send();
    }

    public function getRecord(): ?CompanySettingModel
    {
        return CompanySettingModel::current();
    }
}
