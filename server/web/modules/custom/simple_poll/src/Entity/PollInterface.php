<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Entity;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\Core\Entity\EntityPublishedInterface;
use Drupal\user\EntityOwnerInterface;

/**
 * Provides an interface defining a Poll entity.
 */
interface PollInterface extends ContentEntityInterface, EntityPublishedInterface, EntityChangedInterface, EntityOwnerInterface {

  /**
   * Gets the poll question.
   */
  public function getQuestion(): string;

  /**
   * Whether the vote tally should be exposed to voters once they have voted.
   */
  public function showResults(): bool;

  /**
   * Gets the answer options belonging to this poll, in display order.
   *
   * @return \Drupal\simple_poll\Entity\PollOptionInterface[]
   */
  public function getOptions(): array;

}
