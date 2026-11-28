<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo53;

final class Form53Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo53 $repository;

	public function __construct(FormFactory $formFactory, Repo53 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addText('f53x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f53x1', 'F53x1')->setRequired('Fill f53x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f53x2', 'E-mail');
		$form->addSelect('f53x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f53x4', 'Flag');
		$form->addInteger('f53x5', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f53x6', 'Text', 40, 4)->setNullable();
		$form->addHidden('f53x7');
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'g53a', false);
		\Gen\Forms\Helpers\Helper6::add($form, 'g53b', true);
		if ($this->extended) {
			$form->addText('f53ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f53x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f53x0'] ?? null;
		if ($form['f53x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
