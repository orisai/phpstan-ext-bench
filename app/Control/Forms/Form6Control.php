<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo6;

final class Form6Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo6 $repository;

	public function __construct(FormFactory $formFactory, Repo6 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addHidden('f6x0');
		$form->addRadioList('f6x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f6x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		\Gen\Forms\Helpers\Helper2::add($form, 'g6a', false);
		if ($this->extended) {
			$form->addText('f6ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g6b', true);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f6x0'] ?? ''));
		$this->redirect('this');
	}

}
