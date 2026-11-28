<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo135;

final class Form135Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo135 $repository;

	public function __construct(FormFactory $formFactory, Repo135 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addText('f135x0', 'F135x0')->setRequired('Fill f135x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f135x1', 'E-mail');
		$form->addSelect('f135x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f135x3', 'Flag');
		$form->addInteger('f135x4', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f135x5', 'Text', 40, 4)->setNullable();
		(new \Gen\Forms\Helpers\Helper5())->add($form, 'g135a', false);
		\Gen\Forms\Helpers\Helper8::add($form, 'g135b', false);
		if ($this->extended) {
			$form->addText('f135ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f135x0'] ?? null;
		if ($form['f135x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
