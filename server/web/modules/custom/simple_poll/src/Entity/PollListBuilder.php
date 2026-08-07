<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Entity;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityListBuilder;
use Drupal\Core\Link;
use Drupal\Core\Url;

class PollListBuilder extends EntityListBuilder {

  public function buildHeader(): array {
    $header['question'] = $this->t('Question');
    $header['status'] = $this->t('Published');
    $header['show_results'] = $this->t('Show results');
    $header['options'] = $this->t('Options');
    $header['votes'] = $this->t('Votes');
    $header['language'] = $this->t('Language');
    $header['updated'] = $this->t('Updated');

    return $header + parent::buildHeader();
  }

  public function buildRow(EntityInterface $entity): array {
    assert($entity instanceof PollInterface);

    $question = $entity->getQuestion();
    if ($question === '') {
      $question = (string) $this->t('Untitled poll @id', ['@id' => (string) $entity->id()]);
    }

    $row['question'] = Link::fromTextAndUrl($question, $entity->toUrl())->toString();
    $row['status'] = $entity->isPublished() ? $this->t('Yes') : $this->t('No');
    $row['show_results'] = $entity->showResults() ? $this->t('Yes') : $this->t('No');
    $row['options'] = (string) count(\Drupal::entityTypeManager()->getStorage('simple_poll_option')->loadByProperties(['poll' => $entity->id()]));
    $row['votes'] = (string) count(\Drupal::entityTypeManager()->getStorage('simple_poll_vote')->loadByProperties(['poll' => $entity->id()]));
    $row['language'] = $entity->language()->getId();
    $row['updated'] = \Drupal::service('date.formatter')->format($entity->getChangedTime(), 'short');

    return $row + parent::buildRow($entity);
  }

  public function getDefaultOperations(EntityInterface $entity): array {
    assert($entity instanceof PollInterface);

    $operations = parent::getDefaultOperations($entity);
    $operations['options'] = [
      'title' => $this->t('Options'),
      'weight' => 15,
      'url' => Url::fromRoute('simple_poll.poll_options', ['simple_poll_poll' => $entity->id()]),
    ];
    $operations['votes'] = [
      'title' => $this->t('Votes'),
      'weight' => 16,
      'url' => Url::fromRoute('simple_poll.poll_votes', ['simple_poll_poll' => $entity->id()]),
    ];

    return $operations;
  }

}
