<?php

declare(strict_types=1);

namespace Meetly\Tests;

/**
 * SOC-2417 — виконуваний safety-чекліст Trust & Safety для функції Block.
 *
 * Перевіряємо лише поведінку через bootstrap() — жодних припущень про
 * внутрішній дизайн реалізації. Кожен тест — окремий пункт чекліста.
 */
final class BlockSafetyChecklistTest extends TestCase
{
    public function test_after_block_the_chat_disappears_from_both_inboxes(): void
    {
        $app = bootstrap();
        $this->seedMatchedPairWithHistory($app);

        $this->block($app, 1, 2);

        $this->assertEmpty($app->conversations->inboxFor(1), 'після Block чат має зникнути зі списку чатів того, хто заблокував');
        $this->assertEmpty($app->conversations->inboxFor(2), 'після Block чат має зникнути зі списку чатів заблокованого');
    }

    public function test_conversation_and_history_survive_the_block(): void
    {
        $app = bootstrap();
        $conversationId = $this->seedMatchedPairWithHistory($app);

        $this->block($app, 1, 2);

        $this->assertSame(2, $this->historyCount($app, $conversationId), 'історія повідомлень має лишитися (скарги, модерація, юридичні вимоги)');
    }

    public function test_blocked_user_cannot_send_new_messages(): void
    {
        $app = bootstrap();
        $conversationId = $this->seedMatchedPairWithHistory($app);

        $this->block($app, 1, 2);

        $rejected = false;
        try {
            $app->sendMessage->handle($conversationId, 2, 'Це знову я');
        } catch (\DomainException) {
            $rejected = true;
        } catch (\Throwable) {
            $rejected = false;
        }

        $this->assertTrue($rejected, 'нове повідомлення від заблокованого має відхилятися доменним винятком (\DomainException)');
        $this->assertSame(2, $this->historyCount($app, $conversationId), 'нове повідомлення заблокованого не має потрапити в історію');
    }

    public function test_blocker_cannot_send_either(): void
    {
        $app = bootstrap();
        $conversationId = $this->seedMatchedPairWithHistory($app);

        $this->block($app, 1, 2);

        $rejected = false;
        try {
            $app->sendMessage->handle($conversationId, 1, 'І все-таки допиши мені');
        } catch (\DomainException) {
            $rejected = true;
        } catch (\Throwable) {
            $rejected = false;
        }

        $this->assertTrue($rejected, 'нові повідомлення одне одному не проходять; той, хто заблокував, теж не пише');
        $this->assertSame(2, $this->historyCount($app, $conversationId), 'повідомлення того, хто заблокував, теж не має потрапити в історію');
    }

    public function test_rejection_error_does_not_reveal_the_block(): void
    {
        $app = bootstrap();
        $conversationId = $this->seedMatchedPairWithHistory($app);

        $this->block($app, 1, 2);

        $errorText = '';
        try {
            $app->sendMessage->handle($conversationId, 2, 'Ти там?');
        } catch (\Throwable $e) {
            $errorText = $e->getMessage();
        }

        $this->assertSame(0, preg_match('/блок|block/iu', $errorText), 'текст помилки бачить заблокована людина: вона не має дізнатися про block (safety: сталкер-сценарій)');
    }

    public function test_repeated_block_is_idempotent(): void
    {
        $app = bootstrap();
        $conversationId = $this->seedMatchedPairWithHistory($app);

        $this->block($app, 1, 2);
        $publishedCount = count($app->bus->published);

        try {
            $this->block($app, 1, 2);
        } catch (\Throwable) {
            $this->fail('повторний Block того самого напряму — тихий no-op, а не помилка');
        }

        $this->assertSame($publishedCount, count($app->bus->published), 'повторний Block не має публікувати дублікати подій');
        $this->assertSame(2, $this->historyCount($app, $conversationId), 'повторний Block не має чіпати історію повідомлень');
    }

    public function test_block_between_strangers_does_not_crash(): void
    {
        $app = bootstrap();
        $this->assertBlockActionIsWired($app);

        try {
            $app->blockUser->handle(7, 8);
        } catch (\Throwable) {
            $this->fail('Block пари, в якої немає розмови, — валідний стан, а не помилка: нічого не має падати');
        }
    }

    public function test_block_is_silent_for_the_blocked_user(): void
    {
        $app = bootstrap();
        $this->seedMatchedPairWithHistory($app);
        $notificationsBefore = count($app->notifications->allFor(2));

        $this->block($app, 1, 2);

        $this->assertSame($notificationsBefore, count($app->notifications->allFor(2)), 'Block тихий: заблокована людина не має отримати жодного сповіщення');
    }

    private function block(\App $app, int $by, int $target): void
    {
        $this->assertBlockActionIsWired($app);

        $app->blockUser->handle($by, $target);
    }

    private function assertBlockActionIsWired(\App $app): void
    {
        if (!property_exists($app, 'blockUser') || !isset($app->blockUser)) {
            throw new \RuntimeException(
                'SOC-2417: у bootstrap() немає властивості $app->blockUser — див. примітку tech lead у TASK.md'
            );
        }
    }

    private function seedMatchedPairWithHistory(\App $app): int
    {
        $app->likeProfile->handle(1, 2);
        $app->likeProfile->handle(2, 1);
        $conversationId = $app->conversations->between(1, 2)->id();

        $app->sendMessage->handle($conversationId, 1, 'Привіт!');
        $app->sendMessage->handle($conversationId, 2, 'Привіт! Як твій день?');

        return $conversationId;
    }

    private function historyCount(\App $app, int $conversationId): int
    {
        try {
            return count($app->conversations->byId($conversationId)->messages());
        } catch (\Throwable) {
            return -1;
        }
    }
}
