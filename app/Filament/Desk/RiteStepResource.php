<?php

namespace App\Filament\Desk;

use App\Filament\Desk\RiteStepResource\Pages;
use App\Models\RiteStep;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RiteStepResource extends Resource
{
    protected static ?string $model = RiteStep::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Manasik';

    protected static ?string $modelLabel = 'Hajj and Umrah Guide';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('rite_name')->label('Rite')->required()->maxLength(180),
                Forms\Components\Select::make('journey')->label('Journey')->options(['umrah' => 'Umrah', 'hajj_tamattu' => 'Hajj Tamattu', 'hajj_qiran' => 'Hajj Qiran', 'hajj_ifrad' => 'Hajj Ifrad'])->required(),
                Forms\Components\TextInput::make('rite_day')->label('Day of the rite')->required()->maxLength(180),
                Forms\Components\DatePicker::make('done_on')->label('Completed'),
                Forms\Components\Toggle::make('completed')->label('Completed'),
                Forms\Components\TextInput::make('group_name')->label('Group')->required()->maxLength(180),
                Forms\Components\Textarea::make('coach_note')->label('Group note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('rite_name')->label('Rite')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('journey')->label('Journey')->badge()->searchable(),
                Tables\Columns\TextColumn::make('rite_day')->label('Day of the rite')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('done_on')->label('Completed')->date()->sortable(),
                Tables\Columns\IconColumn::make('completed')->label('Completed')->boolean(),
                Tables\Columns\TextColumn::make('group_name')->label('Group')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('coach_note')->label('Group note')->limit(40)->toggleable(),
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
