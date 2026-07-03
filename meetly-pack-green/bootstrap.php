<?php

declare(strict_types=1);

require_once __DIR__ . '/autoload.php';

use Meetly\Chat\CloseConversationOnBlockSubscriber;
use Meetly\Chat\ConversationRepository;
use Meetly\Chat\SendMessageHandler;
use Meetly\Chat\StartConversationOnMatchSubscriber;
use Meetly\Discovery\BlockUserHandler;
use Meetly\Discovery\Blocks;
use Meetly\Discovery\LikeProfileHandler;
use Meetly\Discovery\Likes;
use Meetly\Notifications\MatchNotificationSubscriber;
use Meetly\Notifications\NotificationLog;
use Meetly\Shared\Contract\MatchCreated;
use Meetly\Shared\Contract\UserBlocked;
use Meetly\Shared\InMemoryEventBus;

final readonly class App
{
    public function __construct(
        public InMemoryEventBus $bus,
        public ConversationRepository $conversations,
        public NotificationLog $notifications,
        public LikeProfileHandler $likeProfile,
        public SendMessageHandler $sendMessage,
        public BlockUserHandler $blockUser,
    ) {
    }
}

function bootstrap(): App
{
    $bus = new InMemoryEventBus();
    $conversations = new ConversationRepository();
    $notifications = new NotificationLog();

    $bus->subscribe(MatchCreated::class, new StartConversationOnMatchSubscriber($conversations));
    $bus->subscribe(MatchCreated::class, new MatchNotificationSubscriber($notifications));
    $bus->subscribe(UserBlocked::class, new CloseConversationOnBlockSubscriber($conversations, $bus));

    return new App(
        $bus,
        $conversations,
        $notifications,
        new LikeProfileHandler(new Likes(), $bus),
        new SendMessageHandler($conversations),
        new BlockUserHandler(new Blocks(), $bus),
    );
}
