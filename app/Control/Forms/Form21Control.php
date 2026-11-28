<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo21;

final class Form21Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo21 $repository;

	public function __construct(FormFactory $formFactory, Repo21 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addCheckbox('f21x0', 'Flag');
		$form->addInteger('f21x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f21x2', 'Text', 40, 4)->setNullable();
		$form->addHidden('f21x3');
		$form->addRadioList('f21x4', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f21x5', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		(new \Gen\Forms\Helpers\Helper7())->add($form, 'g21a', false);
		if ($this->extended) {
			$form->addText('f21ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper14::add($form, 'g21b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f21x0'] ?? ''));
		$this->redirect('this');
	}

}
