<?php

declare(strict_types=1);

namespace Meetly\Tests;

final class BlockUserTest extends TestCase
{
    public function test_block_closes_the_conversation_for_both_users(): void
    {
        $app = bootstrap();
        $app->likeProfile->handle(1, 2);
        $app->likeProfile->handle(2, 1);

        $app->blockUser->handle(1, 2);

        $this->assertEmpty($app->conversations->inboxFor(1), 'чат має зникнути з інбоксу того, хто заблокував');
        $this->assertEmpty($app->conversations->inboxFor(2), 'чат має зникнути з інбоксу заблокованого');
    }

    public function test_block_does_not_delete_message_history(): void
    {
        $app = bootstrap();
        $app->likeProfile->handle(1, 2);
        $app->likeProfile->handle(2, 1);
        $conversationId = $app->conversations->between(1, 2)->id();
        $app->sendMessage->handle($conversationId, 1, 'Привіт!');

        $app->blockUser->handle(2, 1);

        $this->assertCount(1, $app->conversations->byId($conversationId)->messages(), 'історія повідомлень має зберегтися після блокування');
    }

    public function test_blocked_pair_cannot_exchange_new_messages(): void
    {
        $app = bootstrap();
        $app->likeProfile->handle(1, 2);
        $app->likeProfile->handle(2, 1);
        $conversationId = $app->conversations->between(1, 2)->id();

        $app->blockUser->handle(1, 2);

        try {
            $app->sendMessage->handle($conversationId, 2, 'Ну привіт');
        } catch (\DomainException) {
            return;
        }

        $this->fail('після блокування жодна зі сторін не має писати в закриту розмову — очікуємо DomainException');
    }

    public function test_blocking_twice_does_not_publish_a_second_fact(): void
    {
        $app = bootstrap();
        $app->likeProfile->handle(1, 2);
        $app->likeProfile->handle(2, 1);

        $app->blockUser->handle(1, 2);
        $app->blockUser->handle(1, 2);

        $published = array_filter(
            $app->bus->published,
            fn (object $event): bool => $event instanceof \Meetly\Shared\Contract\UserBlocked,
        );
        $this->assertCount(1, $published, 'повторне блокування не має публікувати UserBlocked вдруге');
    }

    public function test_blocking_without_a_conversation_is_silently_ignored(): void
    {
        $app = bootstrap();

        $app->blockUser->handle(1, 2);

        $this->assertTrue(true, 'блокування без розмови між парою не має кидати помилку');
    }

    public function test_block_is_not_notified_to_either_side(): void
    {
        $app = bootstrap();
        $app->likeProfile->handle(1, 2);
        $app->likeProfile->handle(2, 1);

        $app->blockUser->handle(1, 2);

        $this->assertCount(1, $app->notifications->allFor(1), 'блокування не додає нових сповіщень понад ті, що вже були від метчу');
        $this->assertCount(1, $app->notifications->allFor(2), 'блокування не додає нових сповіщень понад ті, що вже були від метчу');
    }
}
