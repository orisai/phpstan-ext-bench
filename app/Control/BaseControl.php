<?php declare(strict_types = 1);

namespace Gen\Control;

use Nette\Application\UI\Control;

/**
 * @property-read \Nette\Bridges\ApplicationLatte\Template $template
 */
abstract class BaseControl extends Control
{

	public function render(): void
	{
		$this->template->setFile($this->getTemplateFilePath());
		$this->template->render();
	}

	protected function getTemplateFilePath(): string
	{
		$reflection = new \ReflectionClass($this);

		return dirname((string) $reflection->getFileName()) . '/templates/' . lcfirst($reflection->getShortName()) . '.latte';
	}

}