<?php declare(strict_types=1);

namespace Tests\Feature;

use Blogging\PostFactory;
use Blogging\TagFactory;
use Contacting\ContactFormFactory;
use Identity\UserFactory;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\KernelTestCase;

final class AdminReachabilityTest extends KernelTestCase
{
    #[Test]
    public function login_redirect(): void
    {
        // Act
        $response = $this->get('admin');

        // Assert
        $response->assertRedirect('admin/login');
    }

    #[DataProvider('pages')]
    #[Test]
    public function page_is_reachable(string $page): void
    {
        // Arrange
        $this->actingAs(
            UserFactory::new()->make()
        );

        // Act
        $response = $this->get($page);

        // Assert
        $response->assertOk();
    }

    #[Test]
    public function pages_with_records_are_reachable(): void
    {
        // Arrange
        $this->actingAs(UserFactory::new()->make());
        $post = PostFactory::new()->published()->create();
        $tag = TagFactory::new()->create();
        ContactFormFactory::new()->create();
        DB::table('preventing_spam_quarantined_messages')->insert([
            'id' => 1,
            'detection_method' => 'multi',
            'message_type' => 'Contacting\\Contract\\ContactMuhammed',
            'message_value' => '{}',
            'quarantined_at' => '2026-01-01 00:00:00',
        ]);

        // Act & Assert
        foreach ([
            'admin/blog/posts',
            "admin/blog/posts/{$post->id}/edit",
            'admin/blog/tags',
            "admin/blog/tags/{$tag->id}/edit",
            'admin/contact/form-submissions',
            'admin/spam-prevention/quarantine',
        ] as $page) {
            $this->get($page)->assertOk();
        }
    }

    public static function pages(): array
    {
        return [
            ['admin'],
            ['admin/blog/posts'],
            ['admin/blog/posts/create'],
            ['admin/blog/tags'],
            ['admin/blog/tags/create'],
            ['admin/contact/form-submissions'],
            ['admin/application-health'],
            ['admin/schedule/publications'],
            ['admin/schedule/publications/create'],
            ['admin/spam-prevention/quarantine'],
        ];
    }
}
