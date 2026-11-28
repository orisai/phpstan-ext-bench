<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo177;

final class Form177Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo177 $repository;

	public function __construct(FormFactory $formFactory, Repo177 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addHidden('f177x0');
		$form->addRadioList('f177x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f177x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f177x3', 'F177x3')->setRequired('Fill f177x3.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f177x4', 'E-mail');
		$form->addSelect('f177x5', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g177a', false);
		if ($this->extended) {
			$form->addText('f177ext', 'Extended');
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
