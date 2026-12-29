<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Control\BaseControl;
use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;

/** @orisai-nette-component-scope parent write form */ abstract class BaseForm1Control extends BaseControl
{

	protected FormFactory $formFactory;

	public function __construct(FormFactory $formFactory)
	{
		$this->formFactory = $formFactory;
	}

	protected function createComponentForm(): AppForm
	{
		$form = $this->formFactory->create();
		$form->addGroup('Main');
		$this->buildMain($form);
		$form->addGroup('Details');
		$this->buildDetails($form);
		$form->addSubmit('save', 'Save');
		$form->addSubmit('cancel', 'Cancel')->setValidationScope([]);
		$form->onSuccess[] = function (AppForm $form, array $values): void {
			$this->saved($values);
		};

		return $form;
	}

	abstract protected function buildMain(AppForm $form): void;

	protected function buildDetails(AppForm $form): void
	{
		$form->addTextArea('remark', 'Remark');
	}

	/**
	 * @param array<string, mixed> $values
	 */
	abstract protected function saved(array $values): void;

}
