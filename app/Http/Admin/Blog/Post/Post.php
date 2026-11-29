<?php declare(strict_types=1);

namespace App\Http\Admin\Blog\Post;

use Blogging\PostState;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Identity\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

final class Post extends Resource
{
    protected static ?string $model = \Blogging\Post::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Blog';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static ?int $navigationSort = 0;

    protected static ?string $slug = 'blog/posts';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->columnSpan(['default' => 2, 'lg' => 1])
                ->live()
                ->debounce()
                ->required()
                ->afterStateUpdated(fn (?\Blogging\Post $record, Set $set, ?string $state) => ! $record?->isPublished() && $set('slug', Str::slug((string) $state))),
            TextInput::make('slug')
                ->columnSpan(['default' => 2, 'lg' => 1])
                ->disabled(static fn (?\Blogging\Post $record) => $record?->isPublished())
                ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                ->required()
                ->unique(ignorable: static fn ($record) => $record),
            MarkdownEditor::make('body')
                ->required(fn (?\Blogging\Post $record) => $record?->isPublished())
                ->default('')
                ->columnSpan(2),
            TextInput::make('summary')
                ->required(fn (?\Blogging\Post $record) => $record?->isPublished())
                ->default('')
                ->columnSpan(2)
                ->maxLength(255),
            CheckboxList::make('tags')
                ->required(fn (?\Blogging\Post $record) => $record?->isPublished())
                ->relationship('tags', 'name'),
        ]);
    }

    public static function table(Table $table): Table
    {
        /** @var User $user */
        $user = Filament::auth()->user();

        return $table->columns([
            TextColumn::make('id')->label('#'),
            TextColumn::make('title')->searchable(),
            TextColumn::make('state')->badge()->color(static fn (PostState $state) => match (true) {
                PostState::Draft->equals($state) => 'primary',
                PostState::Published->equals($state) => 'success',
                default => null,
            }),
            TextColumn::make('created_at')
                ->label('Created on')
                ->sortable()
                ->dateTime('F jS, Y', $user->timezone),
        ])->recordActions([
            DeleteAction::make(),
            PublishBlogPost::make()->visible(fn (\Blogging\Post $record) => $record->isPublishable()),
            ViewPost::make(),
            EditAction::make(),
        ])->filters([
            SelectFilter::make('state')->options(array_column(PostState::cases(), 'name', 'value')),
        ])->deferFilters(false)->defaultSort('created_at', 'desc');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withCount('tags');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}
