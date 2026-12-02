<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MoneyAimResource\Pages;
use App\Models\MoneyAim;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MoneyAimResource extends Resource
{
    protected static ?string $model = MoneyAim::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Aims';

    protected static ?string $modelLabel = 'Financial Goals';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('aim')->label('Aim')->required()->maxLength(180),
                Forms\Components\TextInput::make('amount')->label('Amount')->numeric(),
                Forms\Components\DatePicker::make('by_date')->label('By'),
                Forms\Components\TextInput::make('habit')->label('Habit that funds it')->required()->maxLength(180),
                Forms\Components\Toggle::make('on_track')->label('On track'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('aim')->label('Aim')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('by_date')->label('By')->date()->sortable(),
                Tables\Columns\TextColumn::make('habit')->label('Habit that funds it')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('on_track')->label('On track')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
