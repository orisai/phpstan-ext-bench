<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo7;

final class Coop7Control extends BaseCooperationControl
{

	private Repo7 $repository;

	public function __construct(FormFactory $formFactory, Repo7 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addRadioList('c7x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('c7x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('c7x2', 'C7x2')->setRequired('Fill c7x2.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('c7x3', 'E-mail');
		$form->addSelect('c7x4', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'k7a', false);
		if ($this->sk) {
			$form->addText('c7sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c7x0'] ?? ''));
		$this->redirect('this');
	}

}
