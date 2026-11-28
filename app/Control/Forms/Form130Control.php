<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo130;

final class Form130Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo130 $repository;

	public function __construct(FormFactory $formFactory, Repo130 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addInteger('f130x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f130x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f130x2');
		$form->addRadioList('f130x3', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f130x4', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f130x5', 'F130x5')->setRequired('Fill f130x5.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f130x6', 'E-mail');
		\Gen\Forms\Helpers\Helper10::add($form, 'g130a', false);
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g130b', false);
		if ($this->extended) {
			$form->addText('f130ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f130x0'] ?? null;
		if ($form['f130x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
