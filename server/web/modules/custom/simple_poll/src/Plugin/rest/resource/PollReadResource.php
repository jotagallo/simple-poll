<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Plugin\rest\resource;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\rest\Attribute\RestResource;
use Drupal\rest\Plugin\ResourceBase;
use Drupal\rest\ResourceResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[RestResource(
  id: 'simple_poll.read',
  label: new TranslatableMarkup('Simple poll read'),
  uri_paths: [
    'canonical' => '/api/simple-poll/polls/{id}',
  ],
)]
class PollReadResource extends ResourceBase {

  public function get($id = NULL): ResourceResponse {
    $poll = \Drupal::entityTypeManager()->getStorage('simple_poll_poll')->load($id);

    if (!$poll || !$poll->isPublished()) {
      throw new NotFoundHttpException();
    }

    $options = [];
    foreach ($poll->getOptions() as $option) {
      $options[] = [
        'id' => $option->id(),
        'title' => $option->getTitle(),
        'description' => $option->getDescription(),
        'image' => $option->getImageFile() ? $option->getImageFile()->createFileUrl(FALSE) : NULL,
      ];
    }

    return new ResourceResponse([
      'id' => $poll->id(),
      'question' => $poll->getQuestion(),
      'show_results' => $poll->showResults(),
      'options' => $options,
    ]);
  }
}
