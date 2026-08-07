<?php

declare(strict_types=1);

namespace Drupal\simple_poll;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\simple_poll\Entity\PollInterface;
use Drupal\simple_poll\Entity\PollOptionInterface;
use Drupal\simple_poll\Entity\PollVoteInterface;
use Symfony\Component\HttpFoundation\RequestStack;

class PollVotingService {
  use StringTranslationTrait;

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected RequestStack $requestStack,
  ) {
  }

  public function getVoterHash(?string $token = NULL): string {
    $token = $token ?? $this->requestStack->getCurrentRequest()->headers->get('X-Voter-Token');
    if ($token === NULL || $token === '') {
      return 'anonymous';
    }

    return hash('sha256', $token);
  }

  public function castVote(PollInterface $poll, PollOptionInterface $option, ?string $token = NULL): PollVoteInterface {
    $voterHash = $this->getVoterHash($token);
    $storage = $this->entityTypeManager->getStorage('simple_poll_vote');

    $existing = $storage->loadByProperties([
      'poll' => $poll->id(),
      'voter_hash' => $voterHash,
    ]);

    if (!empty($existing)) {
      throw new \RuntimeException($this->t('You have already voted in this poll.'));
    }

    $vote = $storage->create([
      'poll' => $poll->id(),
      'option' => $option->id(),
      'voter_hash' => $voterHash,
    ]);
    $vote->save();

    return $vote;
  }

  public function getResults(PollInterface $poll): array {
    $options = $poll->getOptions();
    $voteStorage = $this->entityTypeManager->getStorage('simple_poll_vote');
    $votes = $voteStorage->loadByProperties(['poll' => $poll->id()]);

    $counts = [];
    foreach ($options as $option) {
      $counts[$option->id()] = 0;
    }

    foreach ($votes as $vote) {
      $optionId = $vote->get('option')->target_id;
      if (isset($counts[$optionId])) {
        $counts[$optionId]++;
      }
    }

    $total = count($votes);
    $result = [];
    foreach ($options as $option) {
      $result[] = [
        'id' => $option->id(),
        'title' => $option->getTitle(),
        'count' => $counts[$option->id()],
        'percentage' => $total > 0 ? round(($counts[$option->id()] / $total) * 100, 1) : 0.0,
      ];
    }

    return $result;
  }
}
