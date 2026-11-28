<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo106;

final class Form106Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo106 $repository;

	public function __construct(FormFactory $formFactory, Repo106 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addRadioList('f106x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f106x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f106x2', 'F106x2')->setRequired('Fill f106x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f106x3', 'E-mail');
		$form->addSelect('f106x4', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f106x5', 'Flag');
		$form->addInteger('f106x6', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		\Gen\Forms\Helpers\Helper2::add($form, 'g106a', false);
		if ($this->extended) {
			$form->addText('f106ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g106b', true);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f106x0'] ?? ''));
		$this->redirect('this');
	}

}
