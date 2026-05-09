<?php

namespace App\Filament\Resources\Departments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DepartmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('name_en')
                    ->label('Department Name EN / 部門名 EN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name_ja')
                    ->label('Department Name JA / 部門名 JA')
                    ->searchable(),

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
