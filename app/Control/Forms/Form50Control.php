<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo50;

final class Form50Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo50 $repository;

	public function __construct(FormFactory $formFactory, Repo50 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addTextArea('f50x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f50x1');
		$form->addRadioList('f50x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f50x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f50x4', 'F50x4')->setRequired('Fill f50x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		\Gen\Forms\Helpers\Helper10::add($form, 'g50a', false);
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'g50b', false);
		if ($this->extended) {
			$form->addText('f50ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f50x0'] ?? null;
		if ($form['f50x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
