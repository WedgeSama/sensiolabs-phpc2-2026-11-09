<?php

use App\Audit\UserAuditLog;
use App\Audit\UserEventBridge;
use App\EventDispatcher\AuditingEventDispatcher;
use App\EventDispatcher\EventDispatcher;
use App\Logger\EchoLogger;
use App\Model\User;

require_once __DIR__ . '/vendor/autoload.php';

$logger = new EchoLogger();
$dispatcher = new EventDispatcher();
$dispatcher = new AuditingEventDispatcher($dispatcher, $logger);

$dispatcher->addListener('user.status_update', function (object $user): void {
    var_dump($user->getEmail());
});

$userAuditLog = new UserAuditLog($logger);
$userEventBridge = new UserEventBridge($dispatcher);

$user = new User('alice@example.com');
$user->attach($userAuditLog);
$user->attach($userEventBridge);

$user->activate();
$user->ban();


