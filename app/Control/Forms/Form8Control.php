<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo8;

final class Form8Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo8 $repository;

	public function __construct(FormFactory $formFactory, Repo8 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addText('f8x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f8x1', 'F8x1')->setRequired('Fill f8x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f8x2', 'E-mail');
		$form->addSelect('f8x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f8x4', 'Flag');
		\Gen\Forms\Helpers\Helper16::add($form, 'g8a', false);
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g8b', false);
		if ($this->extended) {
			$form->addText('f8ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f8x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f8x0'] ?? null;
		if ($form['f8x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
