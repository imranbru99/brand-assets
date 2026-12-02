<?php

namespace App\Filament\Desk;

use App\Filament\Desk\BrandAssetResource\Pages;
use App\Models\BrandAsset;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BrandAssetResource extends Resource
{
    protected static ?string $model = BrandAsset::class;

    protected static ?string $navigationIcon = 'heroicon-o-swatch';

    protected static ?string $navigationLabel = 'Brand';

    protected static ?string $modelLabel = 'Brand Assets';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('asset')->label('Asset')->required()->maxLength(180),
                Forms\Components\TextInput::make('format')->label('Format')->required()->maxLength(180),
                Forms\Components\TextInput::make('path')->label('Where')->required()->maxLength(180),
                Forms\Components\Toggle::make('current')->label('Current'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('asset')->label('Asset')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('format')->label('Format')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('path')->label('Where')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('current')->label('Current')->boolean(),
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
