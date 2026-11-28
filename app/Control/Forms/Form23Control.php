<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo23;

final class Form23Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo23 $repository;

	public function __construct(FormFactory $formFactory, Repo23 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addTextArea('f23x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f23x1');
		$form->addRadioList('f23x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f23x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f23x4', 'F23x4')->setRequired('Fill f23x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f23x5', 'E-mail');
		$form->addSelect('f23x6', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f23x7', 'Flag');
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g23a', false);
		\Gen\Forms\Helpers\Helper16::add($form, 'g23b', false);
		if ($this->extended) {
			$form->addText('f23ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f23x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f23x0'] ?? null;
		if ($form['f23x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
