<?php

namespace App\Filament\Books;

use App\Filament\Books\RecipeManagerOpsRecordResource\Pages;
use App\Models\RecipeManagerOpsRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RecipeManagerOpsRecordResource extends Resource
{
    protected static ?string $model = RecipeManagerOpsRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Recipe Manager';

    protected static ?string $modelLabel = 'Recipe Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('recipe_name')->label('Recipe')->required()->maxLength(180),
                Forms\Components\TextInput::make('portion_count')->label('Portions')->numeric(),
                Forms\Components\TextInput::make('food_cost')->label('Food cost')->numeric(),
                Forms\Components\Toggle::make('approved_dish')->label('Approved'),
                Forms\Components\Textarea::make('pass_note')->label('Pass note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('recipe_name')->label('Recipe')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('portion_count')->label('Portions')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('food_cost')->label('Food cost')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('approved_dish')->label('Approved')->boolean(),
                Tables\Columns\TextColumn::make('pass_note')->label('Pass note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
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
