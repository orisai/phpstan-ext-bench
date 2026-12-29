<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Control\BaseControl;
use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;

/** @orisai-nette-component-scope parent write form */ abstract class BaseForm4Control extends BaseControl
{

	protected FormFactory $formFactory;

	public function __construct(FormFactory $formFactory)
	{
		$this->formFactory = $formFactory;
	}

	protected function createComponentForm(): AppForm
	{
		$form = $this->formFactory->create();
		$this->header($form);
		$rows = $form->addDynamic('rows', function (AppContainer $row): void {
			$this->row($row);
			$row->addSubmit('remove', 'Remove')->addRemoveOnClick();
		}, 1);
		$rows->addSubmit('add', 'Add row')->setValidationScope([])->addCreateOnClick();
		$form->addSubmit('save', 'Save')->onClick[] = [$this, 'saveClicked'];

		return $form;
	}

	abstract protected function header(AppForm $form): void;

	abstract protected function row(AppContainer $row): void;

	abstract public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void;

}
