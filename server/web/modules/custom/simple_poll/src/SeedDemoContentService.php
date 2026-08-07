<?php

declare(strict_types=1);

namespace Drupal\simple_poll;

use Drupal\file\Entity\File;
use Drupal\simple_poll\Entity\Poll;
use Drupal\simple_poll\Entity\PollOption;

class SeedDemoContentService {

  public function seedDemoContent(): void {
    $pollStorage = \Drupal::entityTypeManager()->getStorage('simple_poll_poll');
    $optionStorage = \Drupal::entityTypeManager()->getStorage('simple_poll_option');

    $existing = $pollStorage->loadByProperties(['question' => 'Would you use this poll experience in production?']);
    if (!empty($existing)) {
      return;
    }

    $poll = $pollStorage->create([
      'question' => 'Would you use this poll experience in production?',
      'status' => TRUE,
      'show_results' => TRUE,
      'uid' => 1,
      'langcode' => 'en',
    ]);
    $poll->save();

    $options = [
      ['title' => 'Absolutely', 'weight' => 0],
      ['title' => 'Maybe', 'weight' => 1],
      ['title' => 'Not yet', 'weight' => 2],
    ];

    foreach ($options as $index => $optionData) {
      $option = $optionStorage->create([
        'poll' => $poll->id(),
        'title' => $optionData['title'],
        'description' => 'Sample option for local testing',
        'weight' => $optionData['weight'],
      ]);
      $option->save();
    }
  }
}
