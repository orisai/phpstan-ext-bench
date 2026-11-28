<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo35;

final class Form35Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo35 $repository;

	public function __construct(FormFactory $formFactory, Repo35 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addText('f35x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f35x1', 'F35x1')->setRequired('Fill f35x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f35x2', 'E-mail');
		$form->addSelect('f35x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f35x4', 'Flag');
		$form->addInteger('f35x5', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f35x6', 'Text', 40, 4)->setNullable();
		$form->addHidden('f35x7');
		(new \Gen\Forms\Helpers\Helper5())->add($form, 'g35a', false);
		\Gen\Forms\Helpers\Helper8::add($form, 'g35b', false);
		if ($this->extended) {
			$form->addText('f35ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f35x0'] ?? null;
		if ($form['f35x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
