<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Form;

use Drupal\Core\Entity\ContentEntityForm;
use Drupal\Core\Form\FormStateInterface;

class PollForm extends ContentEntityForm {

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form = parent::buildForm($form, $form_state);

    if (isset($form['question'])) {
      $form['question']['#title'] = $this->t('Poll question');
      $form['question']['#description'] = $this->t('Ask one clear question voters can answer quickly.');
    }

    if (isset($form['show_results'])) {
      $form['show_results']['#description'] = $this->t('If enabled, voters can see aggregate results after voting.');
    }

    if (isset($form['status'])) {
      $form['status']['#description'] = $this->t('Unpublished polls stay hidden from the public API.');
    }

    if (isset($form['actions']['submit'])) {
      $form['actions']['submit']['#value'] = $this->entity->isNew() ? $this->t('Create poll') : $this->t('Save poll');
    }

    return $form;
  }

  public function save(array $form, FormStateInterface $form_state): int {
    $entity = $this->getEntity();
    $status = $entity->save();

    $this->messenger()->addStatus($status === SAVED_NEW
      ? $this->t('Poll %label has been created.', ['%label' => $entity->label()])
      : $this->t('Poll %label has been updated.', ['%label' => $entity->label()])
    );

    if ($status === SAVED_NEW) {
      $form_state->setRedirect('simple_poll.poll_options', ['simple_poll_poll' => $entity->id()]);
    }
    else {
      $form_state->setRedirect('entity.simple_poll_poll.collection');
    }

    return $status;
  }

}
