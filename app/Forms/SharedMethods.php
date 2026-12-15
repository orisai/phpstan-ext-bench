<?php declare(strict_types = 1);

namespace Gen\Forms;

use Nette\Forms\Controls\BaseControl;
use Nette\Forms\Controls\SubmitButton;
use Nette\Forms\Controls\TextInput;
use Nette\Forms\Form;

trait SharedMethods
{

	/**
	 * @param string|int $name
	 */
	public function addContainer($name): AppContainer
	{
		$control = new AppContainer();
		$control->currentGroup = $this->currentGroup;
		if ($this->currentGroup !== null) {
			$this->currentGroup->add($control);
		}

		return $this[$name] = $control;
	}

	/**
	 * @param string|\Stringable|null $label
	 */
	public function addEmail(string $name, $label = null, int $maxLength = 255): TextInput
	{
		$control = $this->addText($name, $label, null, $maxLength);
		$control->setHtmlType('email');
		$control->addCondition(Form::Filled)
			->addRule(Form::Email, 'Enter a valid e-mail address.');

		return $control;
	}

	/**
	 * @param callable(AppContainer): void $factory
	 * @param int<0, max> $createDefault
	 *
	 * @orisai-nette-form-adds $name Gen\Forms\AppReplicator
	 */
	public function addDynamic(string $name, callable $factory, int $createDefault = 0, bool $forceDefault = false): AppReplicator
	{
		$control = new AppReplicator($factory, $createDefault, $forceDefault);
		$control->containerClass = AppContainer::class;
		$control->currentGroup = $this->currentGroup;

		return $this[$name] = $control;
	}

	/**
	 * @param string|\Stringable|null $caption
	 *
	 * @orisai-nette-form-adds $name
	 */
	public function addSubmit(string $name, $caption = null, ?\Closure $onSubmit = null): AppSubmitButton
	{
		$control = $this[$name] = new AppSubmitButton($caption);
		if ($onSubmit !== null) {
			$control->onClick[] = $onSubmit;
		}

		return $control;
	}

	/**
	 * @orisai-nette-form-disabler
	 */
	public function setDisabled(): void
	{
		foreach ($this->getComponents(true, BaseControl::class) as $control) {
			$control->setDisabled();
		}
	}

}