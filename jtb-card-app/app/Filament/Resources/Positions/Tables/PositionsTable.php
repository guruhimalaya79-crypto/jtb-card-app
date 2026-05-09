<?php

namespace App\Filament\Resources\Positions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PositionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('title_en')
                    ->label('Position Name EN / 役職名 EN')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('title_ja')
                    ->label('Position Name JA / 役職名 JA')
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
