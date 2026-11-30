<?php

namespace App\Filament\Resources\BookingResource\RelationManagers;

use App\Models\Feature;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FeaturesRelationManager extends RelationManager
{
    protected static string $relationship = 'features';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('price')->money('SAR'),
                Tables\Columns\TextColumn::make('pivot.quantity')->label('Quantity'),
                Tables\Columns\TextColumn::make('line_total')
                    ->label('Line Total')
                    ->state(fn ($record) => $record->pivot->price * $record->pivot->quantity)
                    ->money('SAR'),
                Tables\Columns\IconColumn::make('is_default')->boolean()
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->preloadRecordSelect()
                    ->form(fn(Tables\Actions\AttachAction $action): array => [
                        $action->getRecordSelect()
                            ->reactive()
                            ->afterStateUpdated(function ($set, $state) {
                                if (!$state) return;

                                $feature = Feature::find($state);

                                $set('name', $feature->name ?? '');
                                $set('price', $feature->price ?? 0);
                            }),
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->readOnly(),
                        Forms\Components\TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('SAR ')
                            ->readOnly(),
                        Forms\Components\Checkbox::make('is_default')
                            ->default(1),
                    ])
                    ->recordSelectOptionsQuery(
                        fn(Builder $query): Builder => $query->whereRelation('packages', 'packages.id', $this->getOwnerRecord()->package_id)
                    ),
            ])
            ->actions([
                Tables\Actions\DetachAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DetachBulkAction::make(),
                ]),
            ]);
    }

    // Disable all permissions
    public function canCreate(): bool
    {
        return false;
    }

    public function canAttachAny(): bool
    {
        return false;
    }

    protected function canAttach(): bool
    {
        return false;
    }

    public function canDetachAny(): bool
    {
        return false;
    }

    protected function canDetach(Model $record): bool
    {
        return false;
    }

    public function canDelete($record): bool
    {
        return false;
    }

    public function canEdit($record): bool
    {
        return false;
    }
}
