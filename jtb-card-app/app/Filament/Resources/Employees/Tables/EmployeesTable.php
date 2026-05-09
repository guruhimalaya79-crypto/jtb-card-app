<?php

namespace App\Filament\Resources\Employees\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class EmployeesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('profile_photo')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),

                TextColumn::make('employee_code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('full_name_en')
                    ->label('Nama English')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('full_name_ja')
                    ->label('Nama Jepang')
                    ->searchable(),

                TextColumn::make('branch.name_en')
                    ->label('Cabang')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('display_title_en')
                    ->label('Display Title')
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('department.name_en')
                    ->label('Departemen')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('position.title_en')
                    ->label('Jabatan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                TextColumn::make('mobile_phone')
                    ->label('HP / WhatsApp')
                    ->searchable(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
