<?php declare(strict_types = 1);

namespace Gen\Control;

/**
 * @property-read Typed1Template $template
 */
final class Typed1Control extends BaseControl
{

	public bool $wide = false;

	public function render(): void
	{
		if ($this->wide) {
			$this->template->heading = 'Wide';
		}

		parent::render();
	}

	public function renderCompact(): void
	{
		$this->template->heading = 'Compact';
		$this->template->count = 1;
		parent::render();
	}

}
