<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo98;

final class Form98Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo98 $repository;

	public function __construct(FormFactory $formFactory, Repo98 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addText('f98x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f98x1', 'F98x1')->setRequired('Fill f98x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f98x2', 'E-mail');
		$form->addSelect('f98x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f98x4', 'Flag');
		\Gen\Forms\Helpers\Helper6::add($form, 'g98a', true);
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g98b', false);
		if ($this->extended) {
			$form->addText('f98ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f98x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f98x0'] ?? null;
		if ($form['f98x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
