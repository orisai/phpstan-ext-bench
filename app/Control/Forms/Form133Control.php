<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo133;

final class Form133Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo133 $repository;

	public function __construct(FormFactory $formFactory, Repo133 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addRadioList('f133x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f133x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f133x2', 'F133x2')->setRequired('Fill f133x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f133x3', 'E-mail');
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g133a', false);
		\Gen\Forms\Helpers\Helper6::add($form, 'g133b', true);
		if ($this->extended) {
			$form->addText('f133ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f133x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f133x0'] ?? null;
		if ($form['f133x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
