<?php

declare(strict_types=1);

namespace Drupal\Tests\simple_poll\Functional;

use Drupal\simple_poll\Entity\Poll;
use Drupal\simple_poll\Entity\PollOption;
use Drupal\Tests\BrowserTestBase;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Verifies public access boundaries for Simple Poll.
 *
 * @group simple_poll
 */
#[RunTestsInSeparateProcesses]
class SimplePollAccessControlTest extends BrowserTestBase {
  protected static $modules = ['simple_poll'];

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'stark';

  public function testAnonymousCanOnlyUseApiAndUserEntryPoints(): void {
    $poll = Poll::create([
      'question' => 'Which season do you prefer?',
      'status' => TRUE,
      'show_results' => TRUE,
      'langcode' => 'en',
      'uid' => 1,
    ]);
    $poll->save();

    $option = PollOption::create([
      'poll' => $poll->id(),
      'title' => 'Spring',
      'weight' => 0,
      'langcode' => 'en',
    ]);
    $option->save();

    $this->drupalGet('<front>');
    $this->ensure(str_contains($this->getSession()->getCurrentUrl(), '/user'), 'Anonymous front page should redirect to /user.');

    $this->drupalGet('/admin/content');
    $this->ensure($this->getSession()->getStatusCode() !== 200, 'Anonymous admin/content should not be accessible.');

    $this->drupalGet('/node');
    $this->ensure($this->getSession()->getStatusCode() !== 200, 'Anonymous regular content pages should not be accessible.');

    $this->drupalGet('/api/simple-poll/polls', [], ['Accept' => 'application/json']);
    $this->ensure($this->getSession()->getStatusCode() === 200, 'Anonymous API call should return HTTP 200.');
    $this->assertSession()->responseContains('Which season do you prefer?');

    $admin = $this->drupalCreateUser([
      'access administration pages',
      'administer simple poll',
    ]);
    $this->drupalLogin($admin);

    $this->drupalGet('<front>');
    $this->ensure(str_contains($this->getSession()->getCurrentUrl(), '/admin'), 'Authenticated front page should redirect to /admin.');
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
