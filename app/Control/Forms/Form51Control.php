<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo51;

final class Form51Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo51 $repository;

	public function __construct(FormFactory $formFactory, Repo51 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addHidden('f51x0');
		$form->addRadioList('f51x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f51x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f51x3', 'F51x3')->setRequired('Fill f51x3.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f51x4', 'E-mail');
		$form->addSelect('f51x5', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		(new \Gen\Forms\Helpers\Helper17())->add($form, 'g51a', false);
		if ($this->extended) {
			$form->addText('f51ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper4::add($form, 'g51b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f51x0'] ?? ''));
		$this->redirect('this');
	}

}
