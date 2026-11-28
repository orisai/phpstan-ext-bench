<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo163;

final class Form163Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo163 $repository;

	public function __construct(FormFactory $formFactory, Repo163 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addEmail('f163x0', 'E-mail');
		$form->addSelect('f163x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f163x2', 'Flag');
		$form->addInteger('f163x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g163a', false);
		\Gen\Forms\Helpers\Helper16::add($form, 'g163b', false);
		if ($this->extended) {
			$form->addText('f163ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f163x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f163x0'] ?? null;
		if ($form['f163x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
