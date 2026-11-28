<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo198;

final class Form198Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo198 $repository;

	public function __construct(FormFactory $formFactory, Repo198 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addText('f198x0', 'F198x0')->setRequired('Fill f198x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f198x1', 'E-mail');
		$form->addSelect('f198x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		\Gen\Forms\Helpers\Helper6::add($form, 'g198a', true);
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g198b', false);
		if ($this->extended) {
			$form->addText('f198ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f198x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f198x0'] ?? null;
		if ($form['f198x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
