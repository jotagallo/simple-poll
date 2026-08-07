<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Plugin\rest\resource;

use Drupal\Core\Language\LanguageManagerInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\rest\Attribute\RestResource;
use Drupal\rest\Plugin\ResourceBase;
use Drupal\rest\ResourceResponse;

#[RestResource(
  id: 'simple_poll.languages',
  label: new TranslatableMarkup('Simple poll languages'),
  uri_paths: [
    'canonical' => '/api/simple-poll/languages',
  ],
)]
class LanguageResource extends ResourceBase {

  public function __construct(array $configuration, $plugin_id, $plugin_definition, protected LanguageManagerInterface $languageManager) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  public function get(): ResourceResponse {
    $languages = [];
    foreach ($this->languageManager->getLanguages() as $language) {
      $languages[] = [
        'code' => $language->getId(),
        'name' => $language->getName(),
      ];
    }

    return new ResourceResponse(['languages' => $languages]);
  }
}
