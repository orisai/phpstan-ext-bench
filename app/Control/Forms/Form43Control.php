<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo43;

final class Form43Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo43 $repository;

	public function __construct(FormFactory $formFactory, Repo43 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addRadioList('f43x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f43x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f43x2', 'F43x2')->setRequired('Fill f43x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f43x3', 'E-mail');
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g43a', false);
		\Gen\Forms\Helpers\Helper16::add($form, 'g43b', false);
		if ($this->extended) {
			$form->addText('f43ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f43x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f43x0'] ?? null;
		if ($form['f43x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
