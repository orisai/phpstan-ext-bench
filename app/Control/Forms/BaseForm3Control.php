<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Control\BaseControl;
use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;

/** @orisai-nette-component-scope parent write form */ abstract class BaseForm3Control extends BaseControl
{

	protected FormFactory $formFactory;

	public function __construct(FormFactory $formFactory)
	{
		$this->formFactory = $formFactory;
	}

	protected function createComponentForm(): AppForm
	{
		$form = $this->formFactory->createPlain();
		$this->fields($form);
		$form->addSubmit('send', 'Send');
		$form->setDefaults($this->defaults());
		$form->onSuccess[] = [$this, 'formSucceeded'];
		$form->onError[] = function (AppForm $form): void {
			$this->flashMessage('Errors', 'danger');
		};

		return $form;
	}

	abstract protected function fields(AppForm $form): void;

	/**
	 * @return array<string, mixed>
	 */
	protected function defaults(): array
	{
		return [];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	abstract public function formSucceeded(AppForm $form, array $values): void;

}
