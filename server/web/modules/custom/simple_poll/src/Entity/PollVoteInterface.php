<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Entity;

use Drupal\Core\Entity\ContentEntityInterface;

/**
 * Provides an interface defining a Poll vote entity.
 *
 * Vote entities are immutable audit records created exclusively by
 * \Drupal\simple_poll\PollVotingService::castVote(). They are never edited
 * through a form.
 */
interface PollVoteInterface extends ContentEntityInterface {

  /**
   * Gets the poll this vote belongs to.
   */
  public function getPoll(): ?PollInterface;

  /**
   * Gets the option that was voted for.
   */
  public function getOption(): ?PollOptionInterface;

  /**
   * Gets the pseudonymous voter hash this vote is attributed to.
   */
  public function getVoterHash(): string;

  /**
   * Gets the creation timestamp.
   */
  public function getCreatedTime(): int;

}
