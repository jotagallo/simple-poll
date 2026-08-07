<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Entity;

use Drupal\Core\Entity\Attribute\ContentEntityType;
use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityChangedTrait;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Entity\Routing\AdminHtmlRouteProvider;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\file\FileInterface;
use Drupal\simple_poll\Form\PollOptionDeleteForm;
use Drupal\simple_poll\Form\PollOptionForm;
use Drupal\views\EntityViewsData;

#[ContentEntityType(
  id: 'simple_poll_option',
  label: new TranslatableMarkup('Poll option'),
  label_collection: new TranslatableMarkup('Poll options'),
  handlers: [
    'list_builder' => PollOptionListBuilder::class,
    'views_data' => EntityViewsData::class,
    'form' => [
      'add' => PollOptionForm::class,
      'edit' => PollOptionForm::class,
      'delete' => PollOptionDeleteForm::class,
    ],
    'route_provider' => [
      'html' => AdminHtmlRouteProvider::class,
    ],
  ],
  admin_permission: 'administer simple poll',
  entity_keys: [
    'id' => 'id',
    'uuid' => 'uuid',
    'label' => 'title',
  ],
  links: [
    'canonical' => '/admin/content/simple-poll/options/{simple_poll_option}',
    'add-form' => '/admin/content/simple-poll/options/add',
    'edit-form' => '/admin/content/simple-poll/options/{simple_poll_option}/edit',
    'delete-form' => '/admin/content/simple-poll/options/{simple_poll_option}/delete',
    'collection' => '/admin/content/simple-poll/options',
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
      ->setLabel(new TranslatableMarkup('Poll'))
      ->setSetting('target_type', 'simple_poll_poll')
      ->setRequired(TRUE);

    $fields['title'] = BaseFieldDefinition::create('string')
      ->setLabel(new TranslatableMarkup('Title'))
      ->setRequired(TRUE)
      ->setSetting('max_length', 255)
      ->setDisplayOptions('form', [
        'type' => 'string_textfield',
        'weight' => 0,
        'settings' => [
          'size' => 60,
          'placeholder' => '',
        ],
      ])
      ->setDisplayConfigurable('form', TRUE);

    $fields['description'] = BaseFieldDefinition::create('string_long')
      ->setLabel(new TranslatableMarkup('Description'))
      ->setDisplayOptions('form', [
        'type' => 'string_textarea',
        'weight' => 1,
        'settings' => [
          'rows' => 5,
          'placeholder' => '',
        ],
      ])
      ->setDisplayConfigurable('form', TRUE);

    $fields['image'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(new TranslatableMarkup('Image'))
      ->setSetting('target_type', 'file');

    $fields['weight'] = BaseFieldDefinition::create('integer')
      ->setLabel(new TranslatableMarkup('Weight'))
      ->setDefaultValue(0)
      ->setDisplayOptions('form', [
        'type' => 'number',
        'weight' => 2,
      ])
      ->setDisplayConfigurable('form', TRUE);

    $fields['created'] = BaseFieldDefinition::create('created')
      ->setLabel(new TranslatableMarkup('Created'));

    $fields['changed'] = BaseFieldDefinition::create('changed')
      ->setLabel(new TranslatableMarkup('Changed'));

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
