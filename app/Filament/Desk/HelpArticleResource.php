<?php

namespace App\Filament\Desk;

use App\Filament\Desk\HelpArticleResource\Pages;
use App\Models\HelpArticle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HelpArticleResource extends Resource
{
    protected static ?string $model = HelpArticle::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Articles';

    protected static ?string $modelLabel = 'Knowledge Base';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('title')->label('Title')->required()->maxLength(180),
                Forms\Components\Textarea::make('body')->label('Body')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('product')->label('Product')->required()->maxLength(180),
                Forms\Components\Toggle::make('published')->label('Published'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('body')->label('Body')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('product')->label('Product')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('published')->label('Published')->boolean(),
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
