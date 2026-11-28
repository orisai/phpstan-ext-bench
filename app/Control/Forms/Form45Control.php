<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo45;

final class Form45Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo45 $repository;

	public function __construct(FormFactory $formFactory, Repo45 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addText('f45x0', 'F45x0')->setRequired('Fill f45x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f45x1', 'E-mail');
		$form->addSelect('f45x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f45x3', 'Flag');
		$form->addInteger('f45x4', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f45x5', 'Text', 40, 4)->setNullable();
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g45a', true);
		\Gen\Forms\Helpers\Helper18::add($form, 'g45b', true);
		if ($this->extended) {
			$form->addText('f45ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f45x0'] ?? null;
		if ($form['f45x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
