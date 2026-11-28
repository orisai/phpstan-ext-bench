<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo153;

final class Form153Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo153 $repository;

	public function __construct(FormFactory $formFactory, Repo153 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addText('f153x0', 'F153x0')->setRequired('Fill f153x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f153x1', 'E-mail');
		$form->addSelect('f153x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f153x3', 'Flag');
		$form->addInteger('f153x4', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f153x5', 'Text', 40, 4)->setNullable();
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g153a', false);
		\Gen\Forms\Helpers\Helper6::add($form, 'g153b', true);
		if ($this->extended) {
			$form->addText('f153ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f153x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f153x0'] ?? null;
		if ($form['f153x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
