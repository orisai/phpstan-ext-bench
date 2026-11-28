<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo38;

final class Form38Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo38 $repository;

	public function __construct(FormFactory $formFactory, Repo38 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addSelect('f38x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f38x1', 'Flag');
		$form->addInteger('f38x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f38x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f38x4');
		\Gen\Forms\Helpers\Helper6::add($form, 'g38a', true);
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g38b', false);
		if ($this->extended) {
			$form->addText('f38ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f38x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f38x0'] ?? null;
		if ($form['f38x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
