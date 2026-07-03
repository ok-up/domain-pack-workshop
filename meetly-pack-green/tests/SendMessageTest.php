<?php

declare(strict_types=1);

namespace Meetly\Tests;

final class SendMessageTest extends TestCase
{
    public function test_participants_can_exchange_messages(): void
    {
        $app = bootstrap();
        $app->likeProfile->handle(1, 2);
        $app->likeProfile->handle(2, 1);
        $conversationId = $app->conversations->between(1, 2)->id();

        $app->sendMessage->handle($conversationId, 1, 'Привіт!');
        $app->sendMessage->handle($conversationId, 2, 'Привіт! Як твій день?');

        $messages = $app->conversations->byId($conversationId)->messages();
        $this->assertCount(2, $messages, 'обидва повідомлення мають зберегтися в розмові');
        $this->assertSame(1, $messages[0]->authorId, 'перше повідомлення — від першого користувача');
        $this->assertSame('Привіт!', $messages[0]->body, 'текст першого повідомлення має зберегтися без змін');
        $this->assertSame(2, $messages[1]->authorId, 'друге повідомлення — від другого користувача');
    }

    public function test_stranger_cannot_write_into_a_conversation(): void
    {
        $app = bootstrap();
        $app->likeProfile->handle(1, 2);
        $app->likeProfile->handle(2, 1);
        $conversationId = $app->conversations->between(1, 2)->id();

        try {
            $app->sendMessage->handle($conversationId, 5, 'Привіт, це я');
        } catch (\DomainException) {
            $this->assertEmpty($app->conversations->byId($conversationId)->messages(), 'повідомлення стороннього не має зберегтися в розмові');

            return;
        }

        $this->fail('сторонній користувач не має писати в чужу розмову — очікуємо DomainException');
    }
}
