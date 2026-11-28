<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo86;

final class Form86Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo86 $repository;

	public function __construct(FormFactory $formFactory, Repo86 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addTextArea('f86x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f86x1');
		$form->addRadioList('f86x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f86x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f86x4', 'F86x4')->setRequired('Fill f86x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		\Gen\Forms\Helpers\Helper2::add($form, 'g86a', false);
		if ($this->extended) {
			$form->addText('f86ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g86b', true);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f86x0'] ?? ''));
		$this->redirect('this');
	}

}
