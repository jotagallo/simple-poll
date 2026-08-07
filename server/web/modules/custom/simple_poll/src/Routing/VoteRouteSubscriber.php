<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Routing;

use Drupal\Core\Routing\RouteSubscriberBase;
use Symfony\Component\Routing\RouteCollection;

/**
 * Removes the CSRF header requirement from the public vote REST endpoint.
 *
 * Drupal's REST module adds _access_rest_csrf to all non-GET routes that
 * use cookie-based authentication. Since the vote endpoint is intentionally
 * anonymous (deduplication relies on X-Voter-Token, not sessions), CSRF
 * protection is not applicable and only blocks legitimate API clients.
 */
class VoteRouteSubscriber extends RouteSubscriberBase {

  protected function alterRoutes(RouteCollection $collection): void {
    foreach ($collection->all() as $route) {
      if ($route->getPath() === '/api/simple-poll/polls/{id}/vote') {
        // Remove the CSRF header check so anonymous clients can POST without
        // a Drupal session token. Deduplication is handled by X-Voter-Token.
        $requirements = $route->getRequirements();
        unset($requirements['_csrf_request_header_token']);
        $route->setRequirements($requirements);
      }
    }
  }

}
