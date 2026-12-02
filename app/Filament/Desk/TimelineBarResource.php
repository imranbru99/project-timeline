<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TimelineBarResource\Pages;
use App\Models\TimelineBar;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TimelineBarResource extends Resource
{
    protected static ?string $model = TimelineBar::class;

    protected static ?string $navigationIcon = 'heroicon-o-bars-3';

    protected static ?string $navigationLabel = 'Timeline';

    protected static ?string $modelLabel = 'Project Timeline';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Bar')->required()->maxLength(180),
                Forms\Components\DatePicker::make('start_on')->label('Start'),
                Forms\Components\DatePicker::make('end_on')->label('End'),
                Forms\Components\Toggle::make('slipped')->label('Slipped'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Bar')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('start_on')->label('Start')->date()->sortable(),
                Tables\Columns\TextColumn::make('end_on')->label('End')->date()->sortable(),
                Tables\Columns\IconColumn::make('slipped')->label('Slipped')->boolean(),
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
