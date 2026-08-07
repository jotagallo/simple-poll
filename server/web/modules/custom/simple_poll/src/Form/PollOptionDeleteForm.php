<?php

declare(strict_types=1);

namespace Drupal\simple_poll\Form;

use Drupal\Core\Entity\ContentEntityDeleteForm;
use Drupal\Core\Url;
use Drupal\simple_poll\Entity\PollInterface;

class PollOptionDeleteForm extends ContentEntityDeleteForm {

	protected function getRedirectUrl(): Url {
		/** @var \Drupal\simple_poll\Entity\PollOptionInterface $entity */
		$entity = $this->getEntity();
		$poll = $entity->get('poll')->entity;
		if ($poll instanceof PollInterface) {
			return Url::fromRoute('simple_poll.poll_options', ['simple_poll_poll' => $poll->id()]);
		}

		return parent::getRedirectUrl();
	}

}
