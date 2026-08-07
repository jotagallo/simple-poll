<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Plugin\rest\resource;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\rest\Attribute\RestResource;
use Drupal\rest\Plugin\ResourceBase;
use Drupal\rest\ResourceResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[RestResource(
  id: 'simple_poll.results',
  label: new TranslatableMarkup('Simple poll results'),
  uri_paths: [
    'canonical' => '/api/simple-poll/polls/{id}/results',
  ],
)]
class PollResultsResource extends ResourceBase {

  public function get($id = NULL): ResourceResponse {
    $poll = \Drupal::entityTypeManager()->getStorage('simple_poll_poll')->load($id);
    if (!$poll || !$poll->isPublished()) {
      throw new NotFoundHttpException();
    }

    $service = \Drupal::service('simple_poll.voting');
    return new ResourceResponse([
      'poll_id' => $poll->id(),
      'results' => $service->getResults($poll),
    ]);
  }
}
