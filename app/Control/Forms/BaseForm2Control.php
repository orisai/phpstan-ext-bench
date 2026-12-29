<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Control\BaseControl;
use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;

/** @orisai-nette-component-scope parent write form */ abstract class BaseForm2Control extends BaseControl
{

	protected FormFactory $formFactory;

	public function __construct(FormFactory $formFactory)
	{
		$this->formFactory = $formFactory;
	}

	protected function createComponentForm(): AppForm
	{
		$form = $this->formFactory->create();
		$form->addHidden('id');
		$section = $form->addContainer('section');
		$this->section($section);
		$form->addSubmit('save', 'Save');
		$form->onValidate[] = [$this, 'validateForm'];
		$form->onSuccess[] = [$this, 'formSucceeded'];

		return $form;
	}

	abstract protected function section(\Nette\Forms\Container $section): void;

	public function validateForm(AppForm $form): void
	{
		if ($form['id']->getValue() === '') {
			$form->addError('Missing id');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	abstract public function formSucceeded(AppForm $form, array $values): void;

}
