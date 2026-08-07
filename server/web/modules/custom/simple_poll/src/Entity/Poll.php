<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Entity;

use Drupal\Core\Entity\Attribute\ContentEntityType;
use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityChangedTrait;
use Drupal\Core\Entity\EntityPublishedTrait;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Entity\Routing\AdminHtmlRouteProvider;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\simple_poll\Form\PollDeleteForm;
use Drupal\simple_poll\Form\PollForm;
use Drupal\user\EntityOwnerTrait;
use Drupal\views\EntityViewsData;

#[ContentEntityType(
  id: 'simple_poll_poll',
  label: new TranslatableMarkup('Poll'),
  label_collection: new TranslatableMarkup('Polls'),
  handlers: [
    'list_builder' => PollListBuilder::class,
    'views_data' => EntityViewsData::class,
    'form' => [
      'add' => PollForm::class,
      'edit' => PollForm::class,
      'delete' => PollDeleteForm::class,
    ],
    'route_provider' => [
      'html' => AdminHtmlRouteProvider::class,
    ],
  ],
  admin_permission: 'administer simple poll',
  entity_keys: [
    'id' => 'id',
    'uuid' => 'uuid',
    'label' => 'question',
    'langcode' => 'langcode',
    'published' => 'status',
    'uid' => 'uid',
  ],
  links: [
    'canonical' => '/admin/content/simple-poll/polls/{simple_poll_poll}',
    'add-form' => '/admin/content/simple-poll/polls/add',
    'edit-form' => '/admin/content/simple-poll/polls/{simple_poll_poll}/edit',
    'delete-form' => '/admin/content/simple-poll/polls/{simple_poll_poll}/delete',
    'collection' => '/admin/content/simple-poll/polls',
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
      ->setLabel(new TranslatableMarkup('Question'))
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

    $fields['status'] = BaseFieldDefinition::create('boolean')
      ->setLabel(new TranslatableMarkup('Published'))
      ->setDefaultValue(TRUE)
      ->setDisplayOptions('form', [
        'type' => 'boolean_checkbox',
        'weight' => 2,
      ])
      ->setDisplayConfigurable('form', TRUE);

    $fields['show_results'] = BaseFieldDefinition::create('boolean')
      ->setLabel(new TranslatableMarkup('Show results after voting'))
      ->setDefaultValue(TRUE)
      ->setDisplayOptions('form', [
        'type' => 'boolean_checkbox',
        'weight' => 1,
      ])
      ->setDisplayConfigurable('form', TRUE);

    $fields['uid'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(new TranslatableMarkup('Author'))
      ->setSetting('target_type', 'user')
      ->setDefaultValue(0);

    $fields['created'] = BaseFieldDefinition::create('created')
      ->setLabel(new TranslatableMarkup('Created'));

    $fields['changed'] = BaseFieldDefinition::create('changed')
      ->setLabel(new TranslatableMarkup('Changed'));

    return $fields;
  }

  public function getQuestion(): string {
    $question = trim((string) $this->get('question')->value);
    if ($question !== '') {
      return $question;
    }

    return trim((string) $this->getUntranslated()->get('question')->value);
  }

  public function showResults(): bool {
    return (bool) $this->get('show_results')->value;
  }

  public function getOptions(): array {
    $storage = \Drupal::entityTypeManager()->getStorage('simple_poll_option');
    $entities = $storage->loadByProperties(['poll' => $this->id()]);
    usort($entities, function (PollOptionInterface $left, PollOptionInterface $right): int {
      return (int) ($left->get('weight')->value ?? 0) <=> (int) ($right->get('weight')->value ?? 0);
    });

    return array_values($entities);
  }

}
