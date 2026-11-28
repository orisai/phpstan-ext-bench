<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo22;

final class Form22Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo22 $repository;

	public function __construct(FormFactory $formFactory, Repo22 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addInteger('f22x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f22x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f22x2');
		$form->addRadioList('f22x3', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f22x4', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f22x5', 'F22x5')->setRequired('Fill f22x5.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f22x6', 'E-mail');
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g22a', true);
		if ($this->extended) {
			$form->addText('f22ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$section = $values['section'] ?? [];
		$this->repository->save((string) json_encode($section));
		$this->redirect('this');
	}

}
