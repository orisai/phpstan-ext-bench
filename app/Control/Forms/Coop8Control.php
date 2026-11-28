<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo8;

final class Coop8Control extends BaseCooperationControl
{

	private Repo8 $repository;

	public function __construct(FormFactory $formFactory, Repo8 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addText('c8x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('c8x1', 'C8x1')->setRequired('Fill c8x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		(new \Gen\Forms\Helpers\Helper17())->add($form, 'k8a', false);
		if ($this->sk) {
			$form->addText('c8sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c8x0'] ?? ''));
		$this->redirect('this');
	}

}
