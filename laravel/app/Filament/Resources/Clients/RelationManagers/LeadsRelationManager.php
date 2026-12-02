<?php

namespace App\Filament\Resources\Clients\RelationManagers;

use App\Filament\Resources\Leads\LeadResource;
use App\Models\Lead;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/** Заявки клиента с сайта — только просмотр, заявка открывается по нажатию. */
class LeadsRelationManager extends RelationManager
{
    protected static string $relationship = 'leads';

    protected static ?string $title = 'Заявки с сайта';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->stackedOnMobile()
            ->recordUrl(fn (Lead $record) => LeadResource::getUrl('view', ['record' => $record]))
            ->columns([
                TextColumn::make('created_at')->label('Дата')->dateTime('d.m.Y H:i'),
                TextColumn::make('direction')->label('Направление')->wrap(),
                TextColumn::make('area')->label('Площадь'),
            ]);
    }
}
