<?php declare(strict_types=1);

namespace App\Http\Admin\Blog\Post;

use Blogging\Post;
use Filament\Actions\Action;
use Illuminate\Support\Facades\URL;

final class ViewPost extends Action
{
    public static function getDefaultName(): string
    {
        return 'view';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->color('gray');

        $this->icon('heroicon-s-eye');

        $this->label('View');

        $this->url(fn (Post $record) => URL::to($record->slug), true);
    }
}
