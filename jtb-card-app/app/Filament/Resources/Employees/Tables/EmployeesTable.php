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
                    ->label('Photo / 写真')
                    ->disk('public')
                    ->circular(),

                TextColumn::make('employee_code')
                    ->label('Code / コード')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('full_name_en')
                    ->label('Name EN / 氏名 EN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('full_name_ja')
                    ->label('Name JA / 氏名 JA')
                    ->searchable(),

                TextColumn::make('branch.name_en')
                    ->label('Branch / 支店')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('display_title_en')
                    ->label('Display Title / 表示役職')
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('department.name_en')
                    ->label('Department / 部門')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('position.title_en')
                    ->label('Position / 役職')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email / メール')
                    ->searchable(),

                TextColumn::make('mobile_phone')
                    ->label('Mobile / 携帯')
                    ->searchable(),

                IconColumn::make('is_active')
                    ->label('Active / 有効')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Created At / 作成日')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Active Status / 有効ステータス'),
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
