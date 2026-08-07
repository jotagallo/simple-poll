<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Entity;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityListBuilder;

class PollOptionListBuilder extends EntityListBuilder {

  public function buildHeader(): array {
    $header['title'] = $this->t('Title');
    $header['poll'] = $this->t('Poll');
    $header['weight'] = $this->t('Weight');
    $header['updated'] = $this->t('Updated');

    return $header + parent::buildHeader();
  }

  public function buildRow(EntityInterface $entity): array {
    assert($entity instanceof PollOptionInterface);

    $poll = $entity->get('poll')->entity;

    $row['title'] = $entity->toLink();
    $row['poll'] = $poll ? $poll->toLink() : $this->t('Missing poll');
    $row['weight'] = (string) ($entity->get('weight')->value ?? 0);
    $row['updated'] = \Drupal::service('date.formatter')->format($entity->getChangedTime(), 'short');

    return $row + parent::buildRow($entity);
  }

}
