<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Entity;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityListBuilder;

class PollVoteListBuilder extends EntityListBuilder {

  public function buildHeader(): array {
    $header['poll'] = $this->t('Poll');
    $header['option'] = $this->t('Option');
    $header['voter_hash'] = $this->t('Voter hash');
    $header['created'] = $this->t('Created');

    return $header + parent::buildHeader();
  }

  public function buildRow(EntityInterface $entity): array {
    assert($entity instanceof PollVoteInterface);

    $poll = $entity->getPoll();
    $option = $entity->getOption();
    $hash = $entity->getVoterHash();

    $row['poll'] = $poll ? $poll->toLink() : $this->t('Missing poll');
    $row['option'] = $option ? $option->toLink() : $this->t('Missing option');
    $row['voter_hash'] = strlen($hash) > 18 ? substr($hash, 0, 18) . '…' : $hash;
    $row['created'] = \Drupal::service('date.formatter')->format($entity->getCreatedTime(), 'short');

    return $row + parent::buildRow($entity);
  }

}
