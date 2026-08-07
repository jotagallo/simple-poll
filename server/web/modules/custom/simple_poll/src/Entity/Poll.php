<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Entity;

use Drupal\Core\Entity\Attribute\ContentEntityType;
use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityChangedTrait;
use Drupal\Core\Entity\EntityPublishedTrait;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\user\EntityOwnerTrait;

#[ContentEntityType(
  id: 'simple_poll_poll',
  label: new TranslatableMarkup('Poll'),
  label_collection: new TranslatableMarkup('Polls'),
  entity_keys: [
    'id' => 'id',
    'uuid' => 'uuid',
    'label' => 'question',
    'langcode' => 'langcode',
    'published' => 'status',
    'uid' => 'uid',
  ],
  base_table: 'simple_poll_poll',
  data_table: 'simple_poll_poll_field_data',
  translatable: TRUE,
)]
class Poll extends ContentEntityBase implements PollInterface {

  use EntityChangedTrait;
  use EntityOwnerTrait;
  use EntityPublishedTrait;

  public static function baseFieldDefinitions(EntityTypeInterface $entity_type): array {
    $fields = parent::baseFieldDefinitions($entity_type);

    $fields['question'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Question'))
      ->setRequired(TRUE)
      ->setSetting('max_length', 255);

    $fields['status'] = BaseFieldDefinition::create('boolean')
      ->setLabel(t('Published'))
      ->setDefaultValue(TRUE);

    $fields['show_results'] = BaseFieldDefinition::create('boolean')
      ->setLabel(t('Show results after voting'))
      ->setDefaultValue(TRUE);

    $fields['uid'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Author'))
      ->setSetting('target_type', 'user')
      ->setDefaultValue(0);

    $fields['created'] = BaseFieldDefinition::create('created')
      ->setLabel(t('Created'));

    $fields['changed'] = BaseFieldDefinition::create('changed')
      ->setLabel(t('Changed'));

    return $fields;
  }

  public function getQuestion(): string {
    return (string) $this->get('question')->value;
  }

  public function showResults(): bool {
    return (bool) $this->get('show_results')->value;
  }

  public function getOptions(): array {
    $storage = \Drupal::entityTypeManager()->getStorage('simple_poll_option');
    $entities = $storage->loadByProperties(['poll' => $this->id()]);
    usort($entities, function (mixed $left, mixed $right): int {
      return (int) ($left->get('weight')->value ?? 0) <=> (int) ($right->get('weight')->value ?? 0);
    });

    return array_values($entities);
  }

}
