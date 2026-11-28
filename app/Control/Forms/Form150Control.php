<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo150;

final class Form150Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo150 $repository;

	public function __construct(FormFactory $formFactory, Repo150 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addHidden('f150x0');
		$form->addRadioList('f150x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f150x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		\Gen\Forms\Helpers\Helper10::add($form, 'g150a', false);
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g150b', false);
		if ($this->extended) {
			$form->addText('f150ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f150x0'] ?? null;
		if ($form['f150x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
