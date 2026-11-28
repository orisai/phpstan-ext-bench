<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo90;

final class Form90Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo90 $repository;

	public function __construct(FormFactory $formFactory, Repo90 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addText('f90x0', 'F90x0')->setRequired('Fill f90x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f90x1', 'E-mail');
		$form->addSelect('f90x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		\Gen\Forms\Helpers\Helper10::add($form, 'g90a', false);
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g90b', false);
		if ($this->extended) {
			$form->addText('f90ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f90x0'] ?? null;
		if ($form['f90x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
