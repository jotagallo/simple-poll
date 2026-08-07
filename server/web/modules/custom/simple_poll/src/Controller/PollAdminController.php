<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Url;
use Drupal\simple_poll\Entity\PollInterface;
use Drupal\simple_poll\Entity\PollOptionInterface;
use Drupal\simple_poll\Entity\PollVoteInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class PollAdminController extends ControllerBase {

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManagerService,
    protected DateFormatterInterface $dateFormatter,
  ) {
  }

  public static function create(ContainerInterface $container): self {
    return new self(
      $container->get('entity_type.manager'),
      $container->get('date.formatter'),
    );
  }

  public function optionsTitle(PollInterface $simple_poll_poll): string {
    return (string) $this->t('Options for %poll', ['%poll' => $simple_poll_poll->label()]);
  }

  public function addOptionTitle(PollInterface $simple_poll_poll): string {
    return (string) $this->t('Add option to %poll', ['%poll' => $simple_poll_poll->label()]);
  }

  public function votesTitle(PollInterface $simple_poll_poll): string {
    return (string) $this->t('Votes for %poll', ['%poll' => $simple_poll_poll->label()]);
  }

  public function optionsPage(PollInterface $simple_poll_poll): array {
    $options = $this->entityTypeManagerService->getStorage('simple_poll_option')->loadByProperties([
      'poll' => $simple_poll_poll->id(),
    ]);

    usort($options, function (PollOptionInterface $left, PollOptionInterface $right): int {
      return (int) ($left->get('weight')->value ?? 0) <=> (int) ($right->get('weight')->value ?? 0);
    });

    $rows = [];
    foreach ($options as $option) {
      assert($option instanceof PollOptionInterface);

      $rows[] = [
        'title' => $option->toLink()->toString(),
        'description' => $option->getDescription() ?? '',
        'weight' => (string) ($option->get('weight')->value ?? 0),
        'updated' => $this->dateFormatter->format($option->getChangedTime(), 'short'),
        'operations' => [
          'data' => [
            '#type' => 'operations',
            '#links' => $this->buildOptionOperations($option, $simple_poll_poll),
          ],
        ],
      ];
    }

    return [
      'context' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['simple-poll-admin-context']],
        'poll' => [
          '#markup' => '<p><strong>' . $this->t('Poll question:') . '</strong> ' . $this->getPollQuestion($simple_poll_poll) . '</p>',
        ],
      ],
      'actions' => [
        '#type' => 'operations',
        '#links' => [
          'add_option' => [
            'title' => $this->t('Add option'),
            'url' => Url::fromRoute('simple_poll.poll_option_add', ['simple_poll_poll' => $simple_poll_poll->id()]),
          ],
          'view_votes' => [
            'title' => $this->t('View votes'),
            'url' => Url::fromRoute('simple_poll.poll_votes', ['simple_poll_poll' => $simple_poll_poll->id()]),
          ],
          'back' => [
            'title' => $this->t('Back to polls'),
            'url' => Url::fromRoute('entity.simple_poll_poll.collection'),
          ],
        ],
      ],
      'table' => [
        '#type' => 'table',
        '#header' => [
          $this->t('Title'),
          $this->t('Description'),
          $this->t('Weight'),
          $this->t('Updated'),
          $this->t('Operations'),
        ],
        '#rows' => $rows,
        '#empty' => $this->t('No options yet. Add the first option to publish this poll safely.'),
      ],
    ];
  }

  public function votesPage(PollInterface $simple_poll_poll): array {
    $votes = $this->entityTypeManagerService->getStorage('simple_poll_vote')->loadByProperties([
      'poll' => $simple_poll_poll->id(),
    ]);

    usort($votes, function (PollVoteInterface $left, PollVoteInterface $right): int {
      return $right->getCreatedTime() <=> $left->getCreatedTime();
    });

    $rows = [];
    foreach ($votes as $vote) {
      assert($vote instanceof PollVoteInterface);

      $option = $vote->getOption();
      $hash = $vote->getVoterHash();
      $rows[] = [
        'option' => $option ? $option->label() : $this->t('Missing option'),
        'voter' => strlen($hash) > 18 ? substr($hash, 0, 18) . '...' : $hash,
        'created' => $this->dateFormatter->format($vote->getCreatedTime(), 'short'),
        'operations' => [
          'data' => [
            '#type' => 'operations',
            '#links' => [
              'delete' => [
                'title' => $this->t('Delete'),
                'url' => Url::fromRoute('entity.simple_poll_vote.delete_form', ['simple_poll_vote' => $vote->id()], [
                  'query' => [
                    'destination' => '/admin/content/simple-poll/polls/' . $simple_poll_poll->id() . '/votes',
                  ],
                ]),
              ],
            ],
          ],
        ],
      ];
    }

    return [
      'context' => [
        '#type' => 'container',
        'poll' => [
          '#markup' => '<p><strong>' . $this->t('Poll question:') . '</strong> ' . $this->getPollQuestion($simple_poll_poll) . '</p>',
        ],
      ],
      'actions' => [
        '#type' => 'operations',
        '#links' => [
          'manage_options' => [
            'title' => $this->t('Manage options'),
            'url' => Url::fromRoute('simple_poll.poll_options', ['simple_poll_poll' => $simple_poll_poll->id()]),
          ],
          'all_votes' => [
            'title' => $this->t('View all votes'),
            'url' => Url::fromRoute('entity.simple_poll_vote.collection'),
          ],
        ],
      ],
      'table' => [
        '#type' => 'table',
        '#header' => [
          $this->t('Option'),
          $this->t('Voter hash'),
          $this->t('Created'),
          $this->t('Operations'),
        ],
        '#rows' => $rows,
        '#empty' => $this->t('This poll has no votes yet.'),
      ],
    ];
  }

  /**
   * Builds operation links for a poll option row.
   */
  protected function buildOptionOperations(PollOptionInterface $option, PollInterface $poll): array {
    $destination = '/admin/content/simple-poll/polls/' . $poll->id() . '/options';

    return [
      'edit' => [
        'title' => $this->t('Edit'),
        'url' => Url::fromRoute('entity.simple_poll_option.edit_form', ['simple_poll_option' => $option->id()], [
          'query' => ['destination' => $destination],
        ]),
      ],
      'delete' => [
        'title' => $this->t('Delete'),
        'url' => Url::fromRoute('entity.simple_poll_option.delete_form', ['simple_poll_option' => $option->id()], [
          'query' => ['destination' => $destination],
        ]),
      ],
    ];
  }

  /**
   * Returns a safe poll question string for admin context headings.
   */
  protected function getPollQuestion(PollInterface $poll): string {
    $question = method_exists($poll, 'getQuestion') ? trim((string) $poll->getQuestion()) : trim((string) $poll->label());

    return $question !== ''
      ? $question
      : (string) $this->t('Untitled poll @id', ['@id' => (string) $poll->id()]);
  }

}
