<?php declare(strict_types=1);

namespace PreventingSpam;

use Illuminate\Database\Query\Builder;
use Illuminate\Database\SQLiteConnection;
use Webmozart\Assert\Assert;

/**
 * @phpstan-import-type Row from QuarantinedMessage
 */
final readonly class QuarantinedMessageRepositoryUsingSQLite implements QuarantinedMessageRepository
{
    public const string TABLE = 'preventing_spam_quarantined_messages';

    public function __construct(private SQLiteConnection $db) {}

    /** @throws CouldNotFindQuarantinedMessage */
    public function find(QuarantinedMessageId $id): QuarantinedMessage
    {
        $record = $this->newQuery()->where('id', $id->asInt())->first();

        if (! $record) {
            throw CouldNotFindQuarantinedMessage::withId($id);
        }

        /** @var Row $row */
        $row = (array) $record;

        return QuarantinedMessage::fromDatabase($row);
    }

    public function nextIdentity(): QuarantinedMessageId
    {
        $max = $this->newQuery()->max('id');

        Assert::nullOrInteger($max);

        return QuarantinedMessageId::fromInt(($max ?? 0) + 1);
    }

    public function save(QuarantinedMessage $message): void
    {
        $this->newQuery()->insert($message->toDatabase());
    }

    private function newQuery(): Builder
    {
        return $this->db->table(self::TABLE);
    }
}
