<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo186;

final class Form186Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo186 $repository;

	public function __construct(FormFactory $formFactory, Repo186 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addHidden('f186x0');
		$form->addRadioList('f186x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f186x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		\Gen\Forms\Helpers\Helper2::add($form, 'g186a', false);
		if ($this->extended) {
			$form->addText('f186ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g186b', true);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f186x0'] ?? ''));
		$this->redirect('this');
	}

}
