<?php declare(strict_types=1);

namespace App\Http\Admin\SpamPrevention\Quarantine;

use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Identity\User;
use Illuminate\Support\Str;
use PreventingSpam\QuarantinedMessageReadModel;

final class QuarantinedMessage extends Resource
{
    protected static ?string $model = QuarantinedMessageReadModel::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Spam Prevention';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-inbox';

    protected static ?int $navigationSort = 4;

    protected static ?string $slug = 'spam-prevention/quarantine';

    public static function table(Table $table): Table
    {
        /** @var User $user */
        $user = Filament::auth()->user();

        return $table->columns([
            TextColumn::make('id')
                ->label('')
                ->formatStateUsing(fn (QuarantinedMessageReadModel $record) => "#{$record->id}"),
            TextColumn::make('detection_method'),
            TextColumn::make('message_value')
                ->label('message')
                ->formatStateUsing(fn (QuarantinedMessageReadModel $record) => Str::limit($record->message_value, 25))
                ->tooltip(fn (QuarantinedMessageReadModel $record) => $record->message_type),
            TextColumn::make('quarantined_at')
                ->label('Quarantined At')
                ->dateTime(timezone: $user->timezone),
        ])->recordActions([
            DeleteAction::make()->color('success'),
            Execute::make(),
        ]);
    }

    public static function getPluralModelLabel(): string
    {
        return 'Quarantine';
    }

    public static function getPages(): array
    {
        return [
            'index' => ListQuarantinedMessages::route('/'),
        ];
    }
}
