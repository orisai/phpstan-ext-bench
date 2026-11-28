<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo143;

final class Form143Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo143 $repository;

	public function __construct(FormFactory $formFactory, Repo143 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addText('f143x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f143x1', 'F143x1')->setRequired('Fill f143x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f143x2', 'E-mail');
		$form->addSelect('f143x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f143x4', 'Flag');
		$form->addInteger('f143x5', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f143x6', 'Text', 40, 4)->setNullable();
		$form->addHidden('f143x7');
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g143a', false);
		\Gen\Forms\Helpers\Helper16::add($form, 'g143b', false);
		if ($this->extended) {
			$form->addText('f143ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f143x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f143x0'] ?? null;
		if ($form['f143x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
