<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo28;

final class Form28Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo28 $repository;

	public function __construct(FormFactory $formFactory, Repo28 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addEmail('f28x0', 'E-mail');
		$form->addSelect('f28x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f28x2', 'Flag');
		$form->addInteger('f28x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f28x4', 'Text', 40, 4)->setNullable();
		$form->addHidden('f28x5');
		$form->addRadioList('f28x6', 'Choice', [1 => 'One', 2 => 'Two']);
		\Gen\Forms\Helpers\Helper16::add($form, 'g28a', false);
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g28b', false);
		if ($this->extended) {
			$form->addText('f28ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f28x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f28x0'] ?? null;
		if ($form['f28x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
