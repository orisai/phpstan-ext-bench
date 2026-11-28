<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo18;

final class Form18Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo18 $repository;

	public function __construct(FormFactory $formFactory, Repo18 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addText('f18x0', 'F18x0')->setRequired('Fill f18x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f18x1', 'E-mail');
		$form->addSelect('f18x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		\Gen\Forms\Helpers\Helper6::add($form, 'g18a', true);
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g18b', false);
		if ($this->extended) {
			$form->addText('f18ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f18x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f18x0'] ?? null;
		if ($form['f18x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
