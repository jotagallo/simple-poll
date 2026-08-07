<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Entity;

use Drupal\Core\Entity\Attribute\ContentEntityType;
use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Entity\Routing\AdminHtmlRouteProvider;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\simple_poll\Form\PollVoteDeleteForm;
use Drupal\views\EntityViewsData;

#[ContentEntityType(
  id: 'simple_poll_vote',
  label: new TranslatableMarkup('Poll vote'),
  label_collection: new TranslatableMarkup('Poll votes'),
  handlers: [
    'list_builder' => PollVoteListBuilder::class,
    'views_data' => EntityViewsData::class,
    'form' => [
      'delete' => PollVoteDeleteForm::class,
    ],
    'route_provider' => [
      'html' => AdminHtmlRouteProvider::class,
    ],
  ],
  admin_permission: 'administer simple poll',
  entity_keys: [
    'id' => 'id',
    'uuid' => 'uuid',
  ],
  links: [
    'canonical' => '/admin/content/simple-poll/votes/{simple_poll_vote}',
    'delete-form' => '/admin/content/simple-poll/votes/{simple_poll_vote}/delete',
    'collection' => '/admin/content/simple-poll/votes',
  ],
  base_table: 'simple_poll_vote',
  data_table: 'simple_poll_vote_field_data',
)]
class PollVote extends ContentEntityBase implements PollVoteInterface {

  public static function baseFieldDefinitions(EntityTypeInterface $entity_type): array {
    $fields = parent::baseFieldDefinitions($entity_type);

    $fields['poll'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(new TranslatableMarkup('Poll'))
      ->setSetting('target_type', 'simple_poll_poll')
      ->setRequired(TRUE);

    $fields['option'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(new TranslatableMarkup('Option'))
      ->setSetting('target_type', 'simple_poll_option')
      ->setRequired(TRUE);

    $fields['voter_hash'] = BaseFieldDefinition::create('string')
      ->setLabel(new TranslatableMarkup('Voter hash'))
      ->setRequired(TRUE)
      ->setSetting('max_length', 255);

    $fields['created'] = BaseFieldDefinition::create('created')
      ->setLabel(new TranslatableMarkup('Created'));

    return $fields;
  }

  public function getPoll(): ?PollInterface {
    $entity = $this->get('poll')->entity;
    return $entity instanceof PollInterface ? $entity : NULL;
  }

  public function getOption(): ?PollOptionInterface {
    $entity = $this->get('option')->entity;
    return $entity instanceof PollOptionInterface ? $entity : NULL;
  }

  public function getVoterHash(): string {
    return (string) $this->get('voter_hash')->value;
  }

  public function getCreatedTime(): int {
    return (int) $this->get('created')->value;
  }

}
