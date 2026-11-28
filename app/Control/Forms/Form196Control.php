<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo196;

final class Form196Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo196 $repository;

	public function __construct(FormFactory $formFactory, Repo196 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addRadioList('f196x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f196x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f196x2', 'F196x2')->setRequired('Fill f196x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f196x3', 'E-mail');
		$form->addSelect('f196x4', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f196x5', 'Flag');
		$form->addInteger('f196x6', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		\Gen\Forms\Helpers\Helper12::add($form, 'g196a', true);
		if ($this->extended) {
			$form->addText('f196ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g196b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f196x0'] ?? ''));
		$this->redirect('this');
	}

}
