<?php declare(strict_types=1);

namespace App\Http\Admin\Blog\Tag;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

final class Tag extends Resource
{
    protected static ?string $model = \Blogging\Tag::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Blog';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'blog/tags';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->live()
                ->required()
                ->afterStateUpdated(fn (?\Blogging\Tag $record, Set $set, ?string $state) => ! $record && $set('slug', Str::slug((string) $state))),
            TextInput::make('slug')
                ->disabled(static fn (?\Blogging\Tag $record) => $record instanceof \Blogging\Tag)
                ->required()
                ->unique(ignorable: static fn ($record) => $record),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable(),
            TextColumn::make('slug'),
            TextColumn::make('posts_count')
                ->label('# Posts')
                ->counts('posts'),
        ])->recordActions([
            DeleteAction::make(),
            EditAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTags::route('/'),
            'create' => CreateTag::route('/create'),
            'edit' => EditTag::route('/{record}/edit'),
        ];
    }
}
