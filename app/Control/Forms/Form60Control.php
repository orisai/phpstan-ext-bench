<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo60;

final class Form60Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo60 $repository;

	public function __construct(FormFactory $formFactory, Repo60 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addHidden('f60x0');
		$form->addRadioList('f60x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f60x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		\Gen\Forms\Helpers\Helper0::add($form, 'g60a', true);
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g60b', true);
		if ($this->extended) {
			$form->addText('f60ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f60x0'] ?? null;
		if ($form['f60x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
