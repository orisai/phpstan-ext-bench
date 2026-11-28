<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo6;

final class Coop6Control extends BaseCooperationControl
{

	private Repo6 $repository;

	public function __construct(FormFactory $formFactory, Repo6 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addHidden('c6x0');
		$form->addRadioList('c6x1', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('c6x2', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('c6x3', 'C6x3')->setRequired('Fill c6x3.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'k6a', true);
		if ($this->sk) {
			$form->addText('c6sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c6x0'] ?? ''));
		$this->redirect('this');
	}

}
