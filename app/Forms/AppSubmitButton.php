<?php declare(strict_types = 1);

namespace Gen\Forms;

use Kdyby\Replicator\Container as ReplicatorContainer;
use Nette\Forms\Controls\SubmitButton;

final class AppSubmitButton extends SubmitButton
{

	public function addRemoveOnClick(?callable $callback = null): self
	{
		$this->setValidationScope([]);
		$this->onClick[] = function (SubmitButton $button) use ($callback): void {
			/** @var ReplicatorContainer $replicator */
			$replicator = $button->lookup(ReplicatorContainer::class);
			if ($callback !== null) {
				$callback($replicator, $button->getParent());
			}

			$replicator->remove($button->getParent());
		};

		return $this;
	}

	public function addCreateOnClick(bool $allowEmpty = false): self
	{
		$this->onClick[] = function (SubmitButton $button) use ($allowEmpty): void {
			/** @var ReplicatorContainer $replicator */
			$replicator = $button->lookup(ReplicatorContainer::class);
			if ($allowEmpty || $replicator->isAllFilled()) {
				$replicator->createOne();
			}
		};

		return $this;
	}

}