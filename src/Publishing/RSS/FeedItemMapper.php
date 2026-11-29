<?php declare(strict_types=1);

namespace Publishing\RSS;

use Carbon\CarbonImmutable;
use Publishing\UrlGenerator;
use Spatie\Feed\FeedItem;

final readonly class FeedItemMapper
{
    public function __construct(private UrlGenerator $url) {}

    /** @param object{email: string, first_name: string, last_name: string, slug: string, summary: string, title: string, updated_at: string} $post */
    public function __invoke(object $post): FeedItem
    {
        return FeedItem::create()
            ->authorEmail($post->email)
            ->authorName("{$post->first_name} {$post->last_name}")
            ->id($url = $this->url->generate($post->slug))
            ->link($url)
            ->summary($post->summary)
            ->title($post->title)
            ->updated(CarbonImmutable::createFromFormat('Y-m-d H:i:s', $post->updated_at)); // @phpstan-ignore-line
    }
}
