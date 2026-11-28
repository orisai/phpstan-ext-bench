<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo158;

final class Form158Control extends BaseForm3Control
{

	public bool $extended = false;

	private Repo158 $repository;

	public function __construct(FormFactory $formFactory, Repo158 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function fields(AppForm $form): void
	{
		$form->addTextArea('f158x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f158x1');
		$form->addRadioList('f158x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f158x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f158x4', 'F158x4')->setRequired('Fill f158x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		\Gen\Forms\Helpers\Helper6::add($form, 'g158a', true);
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'g158b', false);
		if ($this->extended) {
			$form->addText('f158ext', 'Extended');
		}
	}

	protected function defaults(): array
	{
		return ['f158x0' => $this->repository->defaultName()];
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f158x0'] ?? null;
		if ($form['f158x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
