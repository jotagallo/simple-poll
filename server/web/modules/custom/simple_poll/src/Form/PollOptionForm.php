<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Form;

use Drupal\Core\Entity\ContentEntityForm;
use Drupal\Core\Form\FormStateInterface;
use Drupal\simple_poll\Entity\PollInterface;

class PollOptionForm extends ContentEntityForm {

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $poll = $this->getRouteMatch()->getParameter('simple_poll_poll');
    if ($poll instanceof PollInterface && $this->entity->isNew()) {
      $this->entity->set('poll', $poll->id());
    }

    $form = parent::buildForm($form, $form_state);

    $boundPoll = $this->entity->get('poll')->entity;
    if ($boundPoll instanceof PollInterface) {
      $form['poll_context'] = [
        '#type' => 'item',
        '#title' => $this->t('Poll'),
        '#markup' => $boundPoll->toLink()->toString(),
        '#weight' => -10,
      ];
    }

    if (isset($form['poll'])) {
      unset($form['poll']);
    }

    if (isset($form['title'])) {
      $form['title']['#title'] = $this->t('Option title');
      $form['title']['#description'] = $this->t('Example: "Strongly agree" or "Option A".');
    }

    if (isset($form['description'])) {
      $form['description']['#title'] = $this->t('Optional description');
    }

    if (isset($form['weight'])) {
      $form['weight']['#description'] = $this->t('Lower values are shown first in the voting UI.');
    }

    if (isset($form['actions']['submit'])) {
      $form['actions']['submit']['#value'] = $this->entity->isNew() ? $this->t('Create option') : $this->t('Save option');
    }

    return $form;
  }

  public function save(array $form, FormStateInterface $form_state): int {
    $poll = $this->getRouteMatch()->getParameter('simple_poll_poll');
    if ($poll instanceof PollInterface) {
      $this->entity->set('poll', $poll->id());
    }

    /** @var \Drupal\simple_poll\Entity\PollOptionInterface $entity */
    $entity = $this->getEntity();
    $status = $entity->save();

    $this->messenger()->addStatus($status === SAVED_NEW
      ? $this->t('Poll option %label has been created.', ['%label' => $entity->label()])
      : $this->t('Poll option %label has been updated.', ['%label' => $entity->label()])
    );

    $boundPoll = $entity->get('poll')->entity;
    if ($boundPoll instanceof PollInterface) {
      $form_state->setRedirect('simple_poll.poll_options', ['simple_poll_poll' => $boundPoll->id()]);
    }
    else {
      $form_state->setRedirect('entity.simple_poll_option.collection');
    }

    return $status;
  }

}
