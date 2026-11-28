<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo140;

final class Form140Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo140 $repository;

	public function __construct(FormFactory $formFactory, Repo140 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addTextArea('f140x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f140x1');
		$form->addRadioList('f140x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f140x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f140x4', 'F140x4')->setRequired('Fill f140x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		\Gen\Forms\Helpers\Helper0::add($form, 'g140a', true);
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g140b', true);
		if ($this->extended) {
			$form->addText('f140ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f140x0'] ?? null;
		if ($form['f140x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
