<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo7;

final class Form7Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo7 $repository;

	public function __construct(FormFactory $formFactory, Repo7 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addRadioList('f7x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f7x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f7x2', 'F7x2')->setRequired('Fill f7x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f7x3', 'E-mail');
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g7a', true);
		if ($this->extended) {
			$form->addText('f7ext', 'Extended');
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
