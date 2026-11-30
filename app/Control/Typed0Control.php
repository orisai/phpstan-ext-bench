<?php declare(strict_types = 1);

namespace Gen\Control;

/**
 * @property-read Typed0Template $template
 */
final class Typed0Control extends BaseControl
{

	public function render(): void
	{
		$this->template->heading = 'Typed';
		$this->template->items = ['a' => 'A', 'b' => 'B'];
		parent::render();
	}

}
