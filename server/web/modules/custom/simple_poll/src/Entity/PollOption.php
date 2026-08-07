<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Entity;

use Drupal\Core\Entity\Attribute\ContentEntityType;
use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityChangedTrait;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\file\FileInterface;

#[ContentEntityType(
  id: 'simple_poll_option',
  label: new TranslatableMarkup('Poll option'),
  label_collection: new TranslatableMarkup('Poll options'),
  entity_keys: [
    'id' => 'id',
    'uuid' => 'uuid',
    'label' => 'title',
  ],
  base_table: 'simple_poll_option',
  data_table: 'simple_poll_option_field_data',
  translatable: FALSE,
)]
class PollOption extends ContentEntityBase implements PollOptionInterface {

  use EntityChangedTrait;

  public static function baseFieldDefinitions(EntityTypeInterface $entity_type): array {
    $fields = parent::baseFieldDefinitions($entity_type);

    $fields['poll'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Poll'))
      ->setSetting('target_type', 'simple_poll_poll')
      ->setRequired(TRUE);

    $fields['title'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Title'))
      ->setRequired(TRUE)
      ->setSetting('max_length', 255);

    $fields['description'] = BaseFieldDefinition::create('string_long')
      ->setLabel(t('Description'));

    $fields['image'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Image'))
      ->setSetting('target_type', 'file');

    $fields['weight'] = BaseFieldDefinition::create('integer')
      ->setLabel(t('Weight'))
      ->setDefaultValue(0);

    $fields['created'] = BaseFieldDefinition::create('created')
      ->setLabel(t('Created'));

    $fields['changed'] = BaseFieldDefinition::create('changed')
      ->setLabel(t('Changed'));

    return $fields;
  }

  public function getTitle(): string {
    return (string) $this->get('title')->value;
  }

  public function getDescription(): ?string {
    $value = $this->get('description')->value;
    return $value !== NULL && $value !== '' ? (string) $value : NULL;
  }

  public function getImageFile(): ?FileInterface {
    $file = $this->get('image')->entity;
    return $file instanceof FileInterface ? $file : NULL;
  }

}
