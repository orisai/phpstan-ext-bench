<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo145;

final class Form145Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo145 $repository;

	public function __construct(FormFactory $formFactory, Repo145 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addEmail('f145x0', 'E-mail');
		$form->addSelect('f145x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f145x2', 'Flag');
		$form->addInteger('f145x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g145a', true);
		\Gen\Forms\Helpers\Helper18::add($form, 'g145b', true);
		if ($this->extended) {
			$form->addText('f145ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f145x0'] ?? null;
		if ($form['f145x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
