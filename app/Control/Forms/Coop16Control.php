<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo16;

final class Coop16Control extends BaseCooperationControl
{

	private Repo16 $repository;

	public function __construct(FormFactory $formFactory, Repo16 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addRadioList('c16x0', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('c16x1', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		(new \Gen\Forms\Helpers\Helper13())->add($form, 'k16a', false);
		if ($this->sk) {
			$form->addText('c16sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c16x0'] ?? ''));
		$this->redirect('this');
	}

}
