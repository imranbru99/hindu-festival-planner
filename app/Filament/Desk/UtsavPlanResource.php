<?php

namespace App\Filament\Desk;

use App\Filament\Desk\UtsavPlanResource\Pages;
use App\Models\UtsavPlan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UtsavPlanResource extends Resource
{
    protected static ?string $model = UtsavPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Festivals';

    protected static ?string $modelLabel = 'Hindu Festival Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('festival_name')->label('Festival')->required()->maxLength(180),
                Forms\Components\DatePicker::make('falls_on')->label('Date'),
                Forms\Components\TextInput::make('tithi_name')->label('Tithi')->required()->maxLength(180),
                Forms\Components\TextInput::make('temple_name')->label('Temple')->required()->maxLength(180),
                Forms\Components\TextInput::make('food_plan')->label('Food')->required()->maxLength(180),
                Forms\Components\Toggle::make('public')->label('Public'),
                Forms\Components\Textarea::make('plan')->label('Plan')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('festival_name')->label('Festival')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('falls_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('tithi_name')->label('Tithi')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('temple_name')->label('Temple')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('food_plan')->label('Food')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('public')->label('Public')->boolean(),
                Tables\Columns\TextColumn::make('plan')->label('Plan')->limit(40)->toggleable(),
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
