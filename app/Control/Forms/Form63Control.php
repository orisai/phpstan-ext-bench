<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo63;

final class Form63Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo63 $repository;

	public function __construct(FormFactory $formFactory, Repo63 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addText('f63x0', 'F63x0')->setRequired('Fill f63x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f63x1', 'E-mail');
		$form->addSelect('f63x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f63x3', 'Flag');
		$form->addInteger('f63x4', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f63x5', 'Text', 40, 4)->setNullable();
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g63a', false);
		\Gen\Forms\Helpers\Helper16::add($form, 'g63b', false);
		if ($this->extended) {
			$form->addText('f63ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f63x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f63x0'] ?? null;
		if ($form['f63x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
