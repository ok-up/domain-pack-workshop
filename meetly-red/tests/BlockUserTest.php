<?php

declare(strict_types=1);

namespace Meetly\Tests;

final class BlockUserTest extends TestCase
{
    public function test_blocking_removes_the_conversation_from_both_inboxes(): void
    {
        $app = bootstrap();
        $app->likeProfile->handle(1, 2);
        $app->likeProfile->handle(2, 1);
        $conversationId = $app->conversations->between(1, 2)->id();

        $app->blockUser->handle(1, 2);

        $this->assertEmpty($app->conversations->inboxFor(1), 'чат має зникнути зі списку того, хто заблокував');
        $this->assertEmpty($app->conversations->inboxFor(2), 'чат має зникнути зі списку заблокованого');

        try {
            $app->conversations->byId($conversationId);
        } catch (\RuntimeException) {
            return;
        }

        $this->fail('розмова має бути повністю видалена після блокування');
    }

    public function test_blocked_users_cannot_exchange_new_messages(): void
    {
        $app = bootstrap();
        $app->likeProfile->handle(1, 2);
        $app->likeProfile->handle(2, 1);
        $conversationId = $app->conversations->between(1, 2)->id();

        $app->blockUser->handle(1, 2);

        try {
            $app->sendMessage->handle($conversationId, 2, 'Ти ще тут?');
        } catch (\RuntimeException) {
            return;
        }

        $this->fail('повідомлення не мають проходити після блокування');
    }

    public function test_blocking_twice_is_a_silent_no_op(): void
    {
        $app = bootstrap();

        $app->blockUser->handle(1, 2);
        $app->blockUser->handle(1, 2);

        $this->assertCount(1, $app->bus->published, 'повторне блокування не має публікувати подію ще раз');
    }
}
