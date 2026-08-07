<?php

declare(strict_types=1);

namespace Drupal\simple_poll\EventSubscriber;

use Drupal\Core\Session\AccountProxyInterface;
use Drupal\Core\Url;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

class AnonymousPageAccessSubscriber implements EventSubscriberInterface {

  public function __construct(
    protected AccountProxyInterface $currentUser,
  ) {
  }

  public static function getSubscribedEvents(): array {
    return [
      KernelEvents::REQUEST => ['onRequest', 30],
    ];
  }

  public function onRequest(RequestEvent $event): void {
    if (!$event->isMainRequest()) {
      return;
    }

    $request = $event->getRequest();
    if (!$this->isPageLikeRequest($request->getPathInfo(), $request->getMethod())) {
      return;
    }

    $path = $request->getPathInfo();

    if ($path === '/') {
      $event->setResponse(new RedirectResponse($this->currentUser->isAuthenticated() ? '/admin' : '/user'));
      return;
    }

    if ($this->currentUser->isAuthenticated()) {
      return;
    }

    if ($this->isAnonymousAllowedPath($path)) {
      return;
    }

    $options = [];
    if ($request->getRequestUri() !== '') {
      $options['query']['destination'] = $request->getRequestUri();
    }

    $event->setResponse(new RedirectResponse(Url::fromUserInput('/user', $options)->toString()));
  }

  protected function isAnonymousAllowedPath(string $path): bool {
    $prefixes = [
      '/api/simple-poll',
      '/user',
      '/core/',
      '/themes/',
      '/modules/',
      '/profiles/',
      '/sites/',
    ];

    foreach ($prefixes as $prefix) {
      if (str_starts_with($path, $prefix)) {
        return TRUE;
      }
    }

    return in_array($path, ['/favicon.ico', '/robots.txt'], TRUE);
  }

  protected function isPageLikeRequest(string $path, string $method): bool {
    if ($method !== 'GET') {
      return FALSE;
    }

    if (str_contains($path, '.')) {
      return FALSE;
    }

    return TRUE;
  }

}
