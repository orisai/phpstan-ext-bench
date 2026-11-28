<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo108;

final class Form108Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo108 $repository;

	public function __construct(FormFactory $formFactory, Repo108 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addText('f108x0', 'F108x0')->setRequired('Fill f108x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f108x1', 'E-mail');
		$form->addSelect('f108x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		\Gen\Forms\Helpers\Helper16::add($form, 'g108a', false);
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g108b', false);
		if ($this->extended) {
			$form->addText('f108ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f108x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f108x0'] ?? null;
		if ($form['f108x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
