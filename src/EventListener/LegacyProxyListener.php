<?php

declare(strict_types=1);

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[AsEventListener(KernelEvents::EXCEPTION, priority: 10)]
final class LegacyProxyListener
{
    public function __construct(
        private HttpClientInterface $httpClient,
    ) {
    }

    public function __invoke(ExceptionEvent $event): void
    {
        $request = $event->getRequest();
        $exception = $event->getThrowable();

        if (!$exception instanceof NotFoundHttpException) {
            return;
        }

        if (str_starts_with($request->getPathInfo(), '/legacy')) {
            return;
        }

//        $legacyResponse = $this->httpClient->request('GET', 'http://localhost:8000/legacy/foobar');
//
//        $forgedResponse = new Response(
//            $legacyResponse->getContent(),
//            $legacyResponse->getStatusCode(),
//        );

        $forgedResponse = new Response(
            'Legacy ' . $request->getPathInfo(),
            200,
        );

        $event->setResponse($forgedResponse);
    }
}
