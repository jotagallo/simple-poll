<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Link;
use Drupal\Core\Url;

class AdminDashboardController extends ControllerBase {

  public function build(): array {
    $items = [
      Link::fromTextAndUrl($this->t('Manage polls and options'), Url::fromRoute('entity.simple_poll_poll.collection'))->toRenderable(),
      Link::fromTextAndUrl($this->t('Review all votes'), Url::fromRoute('entity.simple_poll_vote.collection'))->toRenderable(),
    ];

    return [
      'intro' => [
        '#markup' => '<p>' . $this->t('Manage polls first, then open each poll to manage its options and votes in context.') . '</p>',
      ],
      'items' => [
        '#theme' => 'item_list',
        '#items' => $items,
      ],
    ];
  }

}
