<?php

namespace App\Filament\Resources\Branches\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BranchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('branch_code')
                    ->label('Code / コード')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name_en')
                    ->label('Branch Name EN / 支店名 EN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name_ja')
                    ->label('Branch Name JA / 支店名 JA')
                    ->searchable(),

                TextColumn::make('phone')
                    ->label('Phone / 電話番号')
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email / メール')
                    ->searchable(),

                IconColumn::make('is_head_office')
                    ->label('Head Office / 本社')
                    ->boolean(),

                IconColumn::make('is_active')
                    ->label('Active / 有効')
                    ->boolean(),

                TextColumn::make('updated_at')
                    ->label('Updated At / 更新日')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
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
