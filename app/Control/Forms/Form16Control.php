<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo16;

final class Form16Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo16 $repository;

	public function __construct(FormFactory $formFactory, Repo16 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addRadioList('f16x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f16x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f16x2', 'F16x2')->setRequired('Fill f16x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f16x3', 'E-mail');
		$form->addSelect('f16x4', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f16x5', 'Flag');
		$form->addInteger('f16x6', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		\Gen\Forms\Helpers\Helper12::add($form, 'g16a', true);
		if ($this->extended) {
			$form->addText('f16ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g16b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f16x0'] ?? ''));
		$this->redirect('this');
	}

}
