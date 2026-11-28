<?php declare(strict_types = 1);

namespace Gen\Control;

final class MenuControl extends BaseControl
{

	/** @var array<string, string> */
	public array $items = [];

	public function render(): void
	{
		$this->template->items = $this->items;
		parent::render();
	}

}
