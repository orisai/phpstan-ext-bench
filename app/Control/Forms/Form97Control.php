<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo97;

final class Form97Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo97 $repository;

	public function __construct(FormFactory $formFactory, Repo97 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addRadioList('f97x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f97x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f97x2', 'F97x2')->setRequired('Fill f97x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f97x3', 'E-mail');
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g97a', false);
		if ($this->extended) {
			$form->addText('f97ext', 'Extended');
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
