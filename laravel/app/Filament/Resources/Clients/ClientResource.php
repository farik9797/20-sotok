<?php

namespace App\Filament\Resources\Clients;

use App\Filament\Resources\Clients\Pages\CreateClient;
use App\Filament\Resources\Clients\Pages\EditClient;
use App\Filament\Resources\Clients\Pages\ListClients;
use App\Filament\Resources\Clients\RelationManagers\CommentsRelationManager;
use App\Filament\Resources\Clients\RelationManagers\LeadsRelationManager;
use App\Models\Client;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/** Единая база клиентов: с сайта (по номеру из заявки) и заведённые вручную. */
class ClientResource extends Resource
{
    protected static ?string $model = Client::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $recordTitleAttribute = 'phone';

    protected static ?string $modelLabel = 'клиент';

    protected static ?string $pluralModelLabel = 'Клиенты';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?int $navigationSort = 0;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(['default' => 1, 'md' => 2])->schema([
                TextInput::make('name')->label('Имя')->maxLength(120),
                // стандартная проверка tel() не пускает формат сайта «+375 (29) 123-45-67»
                TextInput::make('phone')->label('Телефон')->tel()->telRegex('/^\+?[0-9\s()\-.]{6,40}$/')->required()->maxLength(40),
                Select::make('status')->label('Статус')->options(Client::STATUSES)->default('new')->required()->native(false),
                Select::make('source')->label('Откуда пришёл')->options(Client::SOURCES)->default('phone')->required()->native(false),
                TextInput::make('messenger')->label('Мессенджер')->maxLength(20)->placeholder('Telegram, Viber…'),
                DateTimePicker::make('measure_at')->label('Выезд на замер')->seconds(false),
                TextInput::make('address')->label('Адрес участка')->maxLength(300)->columnSpanFull(),
                FileUpload::make('photos')->label('Фото участка')->columnSpanFull()
                    ->disk('public')->directory('clients')->image()->multiple()->reorderable()
                    ->maxFiles(30)->maxSize(10240)->panelLayout('grid'),
            ]),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('phone')->label('Телефон')->searchable()->description(fn (Client $c) => $c->name),
                TextColumn::make('name')->label('Имя')->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status')->label('Статус')->badge()
                    ->formatStateUsing(fn (string $state) => Client::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) { 'new' => 'warning', 'in_work' => 'info', 'regular' => 'success', 'refused' => 'gray', default => 'primary' }),
                TextColumn::make('source')->label('Откуда')->formatStateUsing(fn (string $state) => Client::SOURCES[$state] ?? $state)->visibleFrom('md'),
                TextColumn::make('measure_at')->label('Замер')->dateTime('d.m.Y H:i')->sortable()->placeholder('—')->wrap(),
                TextColumn::make('created_at')->label('Добавлен')->date('d.m.Y')->sortable()->visibleFrom('xl'),
            ])
            ->filters([
                SelectFilter::make('status')->label('Статус')->options(Client::STATUSES),
                SelectFilter::make('source')->label('Откуда пришёл')->options(Client::SOURCES),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            CommentsRelationManager::class,
            LeadsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClients::route('/'),
            'create' => CreateClient::route('/create'),
            'edit' => EditClient::route('/{record}/edit'),
        ];
    }
}
