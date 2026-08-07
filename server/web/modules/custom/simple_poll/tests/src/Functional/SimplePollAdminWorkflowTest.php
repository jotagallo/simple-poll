<?php

declare(strict_types=1);

namespace Drupal\Tests\simple_poll\Functional;

use Drupal\simple_poll\Entity\Poll;
use Drupal\simple_poll\Entity\PollOption;
use Drupal\simple_poll\Entity\PollVote;
use Drupal\Tests\BrowserTestBase;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Covers admin workflows for poll management.
 *
 * @group simple_poll
 */
#[RunTestsInSeparateProcesses]
class SimplePollAdminWorkflowTest extends BrowserTestBase {

  protected static $modules = ['simple_poll'];

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'stark';

  public function testPollCentricOptionAndVoteManagementFlow(): void {
    $admin = $this->drupalCreateUser([
      'access administration pages',
      'administer simple poll',
    ]);
    $this->drupalLogin($admin);

    $this->drupalGet('/admin');
    $this->assertSession()->linkByHrefExists('/admin/content/simple-poll');

    $this->drupalGet('/admin/content/simple-poll/polls/add');
    $this->submitForm([
      'question[0][value]' => 'Favorite editor?',
      'show_results[value]' => TRUE,
    ], 'Create poll');

    $this->assertSession()->pageTextContains('has been created');

    $polls = \Drupal::entityTypeManager()->getStorage('simple_poll_poll')->loadByProperties([
      'question' => 'Favorite editor?',
    ]);
    $poll = reset($polls);
    $this->ensure($poll !== FALSE, 'Expected created poll to exist.');
    assert($poll instanceof Poll);

    $this->drupalGet('/admin/content/simple-poll/polls/' . $poll->id() . '/options/add');
    $this->submitForm([
      'title[0][value]' => 'VS Code',
      'description[0][value]' => 'Flexible and fast.',
      'weight[0][value]' => 0,
    ], 'Create option');

    $this->assertSession()->pageTextContains('has been created');

    $options = \Drupal::entityTypeManager()->getStorage('simple_poll_option')->loadByProperties([
      'poll' => $poll->id(),
      'title' => 'VS Code',
    ]);
    $option = reset($options);
    $this->ensure($option !== FALSE, 'Expected created option to exist.');
    assert($option instanceof PollOption);

    $this->drupalGet('/admin/content/simple-poll/options/' . $option->id() . '/edit');
    $this->submitForm([
      'title[0][value]' => 'VS Code + Copilot',
      'description[0][value]' => 'Flexible and fast.',
      'weight[0][value]' => 0,
    ], 'Save option');

    $this->assertSession()->pageTextContains('has been updated');

    $vote = PollVote::create([
      'poll' => $poll->id(),
      'option' => $option->id(),
      'voter_hash' => 'abc123-token-hash',
    ]);
    $vote->save();

    $this->drupalGet('/admin/content/simple-poll/polls/' . $poll->id() . '/votes');
    $this->ensure($this->getSession()->getStatusCode() === 200, 'Poll vote page should return HTTP 200.');
    $this->assertSession()->pageTextContains('VS Code + Copilot');
    $this->assertSession()->pageTextContains('abc123-token-hash');
  }

  /**
   * Fails the test with a clear message when a condition is false.
   */
  protected function ensure(bool $condition, string $message): void {
    if (!$condition) {
      throw new \RuntimeException($message);
    }
  }

}
