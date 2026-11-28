<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo15;

final class Coop15Control extends BaseCooperationControl
{

	private Repo15 $repository;

	public function __construct(FormFactory $formFactory, Repo15 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addHidden('c15x0');
		$form->addRadioList('c15x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('c15x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('c15x3', 'C15x3')->setRequired('Fill c15x3.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('c15x4', 'E-mail');
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		(new \Gen\Forms\Helpers\Helper7())->add($form, 'k15a', false);
		if ($this->sk) {
			$form->addText('c15sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c15x0'] ?? ''));
		$this->redirect('this');
	}

}
