<?php

namespace App\Filament\Books;

use App\Filament\Books\CateringManagerPartyResource\Pages;
use App\Models\CateringManagerParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CateringManagerPartyResource extends Resource
{
    protected static ?string $model = CateringManagerParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Catering Manager';

    protected static ?string $modelLabel = 'Accounts · Catering Manager';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('guest_name')->label('Guest')->required()->maxLength(180),
                Forms\Components\TextInput::make('favourite_dish')->label('Favourite dish')->required()->maxLength(180),
                Forms\Components\TextInput::make('cover_count')->label('Usual covers')->numeric(),
                Forms\Components\Textarea::make('guest_note')->label('Guest note')->rows(4)->columnSpanFull(),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\TextInput::make('tax_amount')->label('Tax')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('guest_name')->label('Guest')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('favourite_dish')->label('Favourite dish')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cover_count')->label('Usual covers')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('guest_note')->label('Guest note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('tax_amount')->label('Tax')->searchable()->sortable(),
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
