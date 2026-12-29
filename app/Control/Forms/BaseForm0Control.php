<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Control\BaseControl;
use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;

/** @orisai-nette-component-scope parent write form */ abstract class BaseForm0Control extends BaseControl
{

	protected FormFactory $formFactory;

	public function __construct(FormFactory $formFactory)
	{
		$this->formFactory = $formFactory;
	}

	protected function createComponentForm(): AppForm
	{
		$form = $this->formFactory->create();
		$this->configure($form);
		$form->addSubmit('save', 'Save');
		$form->onSuccess[] = [$this, 'formSucceeded'];

		return $form;
	}

	abstract protected function configure(AppForm $form): void;

	/**
	 * @param array<string, mixed> $values
	 */
	abstract public function formSucceeded(AppForm $form, array $values): void;

}
