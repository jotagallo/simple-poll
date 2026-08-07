<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Plugin\rest\resource;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\rest\Attribute\RestResource;
use Drupal\rest\Plugin\ResourceBase;
use Drupal\rest\ResourceResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[RestResource(
  id: 'simple_poll.vote',
  label: new TranslatableMarkup('Simple poll vote'),
  uri_paths: [
    'canonical' => '/api/simple-poll/polls/{id}/vote',
    'create' => '/api/simple-poll/polls/{id}/vote',
  ],
)]
class PollVoteResource extends ResourceBase {

  public function post($id = NULL): JsonResponse {
    $request = \Drupal::request();
    $body = json_decode((string) $request->getContent(), TRUE);

    if (!is_array($body) || !isset($body['option_id'])) {
      throw new BadRequestHttpException('The option_id field is required.');
    }

    $poll = \Drupal::entityTypeManager()->getStorage('simple_poll_poll')->load($id);
    if (!$poll || !$poll->isPublished()) {
      throw new NotFoundHttpException();
    }

    $option = \Drupal::entityTypeManager()->getStorage('simple_poll_option')->load($body['option_id']);
    if (!$option || (int) $option->get('poll')->target_id !== (int) $poll->id()) {
      throw new BadRequestHttpException('The requested option does not belong to the poll.');
    }

    $token = $request->headers->get('X-Voter-Token');
    $service = \Drupal::service('simple_poll.voting');

    try {
      $service->castVote($poll, $option, $token);
    }
    catch (\RuntimeException $exception) {
      return new JsonResponse(['message' => $exception->getMessage()], 409);
    }

    return new JsonResponse(['message' => 'Vote recorded.']);
  }
}
