<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo73;

final class Form73Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo73 $repository;

	public function __construct(FormFactory $formFactory, Repo73 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addEmail('f73x0', 'E-mail');
		$form->addSelect('f73x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f73x2', 'Flag');
		$form->addInteger('f73x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g73a', false);
		\Gen\Forms\Helpers\Helper6::add($form, 'g73b', true);
		if ($this->extended) {
			$form->addText('f73ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f73x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f73x0'] ?? null;
		if ($form['f73x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
