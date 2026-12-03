<?php

namespace App\Filament\Books;

use App\Filament\Books\TransportComplianceRecordResource\Pages;
use App\Models\TransportComplianceRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TransportComplianceRecordResource extends Resource
{
    protected static ?string $model = TransportComplianceRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Transport Compliance';

    protected static ?string $modelLabel = 'Transport Compliance';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('control_name')->label('Control')->required()->maxLength(180),
                Forms\Components\TextInput::make('rule_ref')->label('Rule reference')->required()->maxLength(180),
                Forms\Components\DatePicker::make('next_due')->label('Next due'),
                Forms\Components\DateTimePicker::make('departed_at')->label('Departed'),
                Forms\Components\Toggle::make('delivered')->label('Delivered'),
                Forms\Components\TextInput::make('quantity_count')->label('Quantity')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('control_name')->label('Control')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('rule_ref')->label('Rule reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_due')->label('Next due')->date()->sortable(),
                Tables\Columns\TextColumn::make('departed_at')->label('Departed')->date()->sortable(),
                Tables\Columns\IconColumn::make('delivered')->label('Delivered')->boolean(),
                Tables\Columns\TextColumn::make('quantity_count')->label('Quantity')->searchable()->sortable(),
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
