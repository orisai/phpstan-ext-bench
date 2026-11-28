<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo123;

final class Form123Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo123 $repository;

	public function __construct(FormFactory $formFactory, Repo123 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addHidden('f123x0');
		$form->addRadioList('f123x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f123x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f123x3', 'F123x3')->setRequired('Fill f123x3.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f123x4', 'E-mail');
		$form->addSelect('f123x5', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g123a', false);
		\Gen\Forms\Helpers\Helper16::add($form, 'g123b', false);
		if ($this->extended) {
			$form->addText('f123ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f123x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f123x0'] ?? null;
		if ($form['f123x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
