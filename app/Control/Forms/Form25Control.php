<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo25;

final class Form25Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo25 $repository;

	public function __construct(FormFactory $formFactory, Repo25 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addRadioList('f25x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f25x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f25x2', 'F25x2')->setRequired('Fill f25x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f25x3', 'E-mail');
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g25a', true);
		\Gen\Forms\Helpers\Helper18::add($form, 'g25b', true);
		if ($this->extended) {
			$form->addText('f25ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f25x0'] ?? null;
		if ($form['f25x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
