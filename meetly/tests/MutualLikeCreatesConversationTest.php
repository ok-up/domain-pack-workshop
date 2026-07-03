<?php

declare(strict_types=1);

namespace Meetly\Tests;

final class MutualLikeCreatesConversationTest extends TestCase
{
    public function test_mutual_like_creates_a_conversation_and_notifies_both(): void
    {
        $app = bootstrap();

        $app->likeProfile->handle(1, 2);
        $app->likeProfile->handle(2, 1);

        $this->assertTrue($app->conversations->hasBetween(1, 2), 'взаємний лайк має створити розмову пари');
        $this->assertCount(1, $app->notifications->allFor(1), 'перший користувач має отримати сповіщення про метч');
        $this->assertCount(1, $app->notifications->allFor(2), 'другий користувач має отримати сповіщення про метч');
    }

    public function test_single_like_does_not_create_a_conversation(): void
    {
        $app = bootstrap();

        $app->likeProfile->handle(1, 2);

        $this->assertTrue(!$app->conversations->hasBetween(1, 2), 'лайк без взаємності не має створювати розмову');
        $this->assertEmpty($app->notifications->allFor(1), 'без метчу сповіщення не надсилаються');
        $this->assertEmpty($app->notifications->allFor(2), 'без метчу сповіщення не надсилаються');
    }
}
