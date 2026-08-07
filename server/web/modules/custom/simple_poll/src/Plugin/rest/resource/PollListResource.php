<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Plugin\rest\resource;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\rest\Attribute\RestResource;
use Drupal\rest\Plugin\ResourceBase;
use Drupal\rest\ResourceResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[RestResource(
  id: 'simple_poll.list',
  label: new TranslatableMarkup('Simple poll list'),
  uri_paths: [
    'canonical' => '/api/simple-poll/polls',
  ],
)]
class PollListResource extends ResourceBase {

  public function get(): ResourceResponse {
    $storage = \Drupal::entityTypeManager()->getStorage('simple_poll_poll');
    $polls = $storage->loadByProperties(['status' => 1]);

    $items = [];
    foreach ($polls as $poll) {
      $items[] = [
        'id' => $poll->id(),
        'question' => $poll->getQuestion(),
        'show_results' => $poll->showResults(),
      ];
    }

    return new ResourceResponse(['polls' => $items]);
  }
}
