<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo115;

final class Form115Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo115 $repository;

	public function __construct(FormFactory $formFactory, Repo115 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addRadioList('f115x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f115x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f115x2', 'F115x2')->setRequired('Fill f115x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f115x3', 'E-mail');
		(new \Gen\Forms\Helpers\Helper5())->add($form, 'g115a', false);
		\Gen\Forms\Helpers\Helper8::add($form, 'g115b', false);
		if ($this->extended) {
			$form->addText('f115ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f115x0'] ?? null;
		if ($form['f115x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
