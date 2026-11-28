<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo111;

final class Form111Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo111 $repository;

	public function __construct(FormFactory $formFactory, Repo111 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addCheckbox('f111x0', 'Flag');
		$form->addInteger('f111x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f111x2', 'Text', 40, 4)->setNullable();
		$form->addHidden('f111x3');
		$form->addRadioList('f111x4', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f111x5', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		(new \Gen\Forms\Helpers\Helper17())->add($form, 'g111a', false);
		if ($this->extended) {
			$form->addText('f111ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper4::add($form, 'g111b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f111x0'] ?? ''));
		$this->redirect('this');
	}

}
