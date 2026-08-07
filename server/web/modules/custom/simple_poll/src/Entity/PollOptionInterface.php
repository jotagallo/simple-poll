<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Entity;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\file\FileInterface;

/**
 * Provides an interface defining a Poll option entity.
 */
interface PollOptionInterface extends ContentEntityInterface, EntityChangedInterface {

  /**
   * Gets the option title.
   */
  public function getTitle(): string;

  /**
   * Gets the option's short description, if any.
   */
  public function getDescription(): ?string;

  /**
   * Gets the referenced image file, if any.
   */
  public function getImageFile(): ?FileInterface;

}
