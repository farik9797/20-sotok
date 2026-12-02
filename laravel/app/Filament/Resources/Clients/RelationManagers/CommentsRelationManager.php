<?php

namespace App\Filament\Resources\Clients\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/** Внутренние комментарии к клиенту: автор и время ставятся сами. */
class CommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'comments';

    protected static ?string $title = 'Комментарии';

    protected static ?string $modelLabel = 'комментарий';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Textarea::make('body')->label('Комментарий')->required()->rows(4)->maxLength(5000)->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->stackedOnMobile()
            ->paginated([10, 25, 50])
            ->columns([
                TextColumn::make('body')->label('Комментарий')->wrap(),
                TextColumn::make('user.name')->label('Автор')->placeholder('—'),
                TextColumn::make('created_at')->label('Дата')->dateTime('d.m.Y H:i'),
            ])
            ->headerActions([
                CreateAction::make()->label('Добавить комментарий')
                    ->mutateDataUsing(fn (array $data) => $data + ['user_id' => auth()->id()]),
            ])
            ->recordActions([
                DeleteAction::make(),
            ]);
    }
}
