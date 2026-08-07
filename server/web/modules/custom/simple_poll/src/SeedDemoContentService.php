<?php

declare(strict_types=1);

namespace Drupal\simple_poll;

use Drupal\Component\Serialization\Yaml;
use Drupal\Core\Entity\EntityStorageInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;

class SeedDemoContentService {

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
  ) {
  }

  public function seedDemoContent(?string $seedFilePath = NULL): int {
    $pollStorage = $this->entityTypeManager->getStorage('simple_poll_poll');
    $optionStorage = $this->entityTypeManager->getStorage('simple_poll_option');
    $seedFilePath = $seedFilePath ?? $this->getDefaultSeedFilePath();

    if (!is_file($seedFilePath)) {
      throw new \RuntimeException(sprintf('Seed file not found: %s', $seedFilePath));
    }

    $raw = file_get_contents($seedFilePath);
    if ($raw === FALSE) {
      throw new \RuntimeException(sprintf('Unable to read seed file: %s', $seedFilePath));
    }

    $seedData = Yaml::decode($raw);
    if (!is_array($seedData) || !isset($seedData['polls']) || !is_array($seedData['polls'])) {
      throw new \RuntimeException(sprintf('Invalid seed format in %s. Expected top-level "polls" list.', $seedFilePath));
    }

    $created = 0;
    foreach ($seedData['polls'] as $entry) {
      if (!is_array($entry)) {
        continue;
      }

      $question = trim((string) ($entry['question'] ?? ''));
      if ($question === '') {
        continue;
      }

      $langcode = (string) ($entry['langcode'] ?? 'en');
      $status = isset($entry['status']) ? (bool) $entry['status'] : TRUE;
      $showResults = isset($entry['show_results']) ? (bool) $entry['show_results'] : TRUE;
      $options = is_array($entry['options'] ?? NULL) ? $entry['options'] : [];

      if (count($options) < 2) {
        continue;
      }

      $existing = $pollStorage->loadByProperties([
        'question' => $question,
        'langcode' => $langcode,
      ]);

      if (!empty($existing)) {
        continue;
      }

      $poll = $pollStorage->create([
        'question' => $question,
        'status' => $status,
        'show_results' => $showResults,
        'uid' => 1,
        'langcode' => $langcode,
      ]);
      $poll->save();

      $this->createPollOptions($optionStorage, (int) $poll->id(), $options);
      $created++;
    }

    return $created;
  }

  protected function getDefaultSeedFilePath(): string {
    return dirname(\Drupal::root()) . '/config/seeds/simple_poll_questions.yml';
  }

  /**
   * @param array<int, array<string, mixed>> $options
   */
  protected function createPollOptions(EntityStorageInterface $optionStorage, int $pollId, array $options): void {
    foreach ($options as $weight => $optionData) {
      if (!is_array($optionData)) {
        continue;
      }

      $title = trim((string) ($optionData['title'] ?? ''));
      if ($title === '') {
        continue;
      }

      $description = trim((string) ($optionData['description'] ?? ''));
      $values = [
        'poll' => $pollId,
        'title' => $title,
        'weight' => is_numeric($optionData['weight'] ?? NULL) ? (int) $optionData['weight'] : $weight,
      ];

      if ($description !== '') {
        $values['description'] = $description;
      }

      $option = $optionStorage->create($values);
      $option->save();
    }
  }
}
