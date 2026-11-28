<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo118;

final class Form118Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo118 $repository;

	public function __construct(FormFactory $formFactory, Repo118 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addEmail('f118x0', 'E-mail');
		$form->addSelect('f118x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f118x2', 'Flag');
		$form->addInteger('f118x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f118x4', 'Text', 40, 4)->setNullable();
		$form->addHidden('f118x5');
		$form->addRadioList('f118x6', 'Choice', [1 => 'One', 2 => 'Two']);
		\Gen\Forms\Helpers\Helper6::add($form, 'g118a', true);
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g118b', false);
		if ($this->extended) {
			$form->addText('f118ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f118x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f118x0'] ?? null;
		if ($form['f118x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
