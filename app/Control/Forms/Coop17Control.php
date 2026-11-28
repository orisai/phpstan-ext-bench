<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo17;

final class Coop17Control extends BaseCooperationControl
{

	private Repo17 $repository;

	public function __construct(FormFactory $formFactory, Repo17 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addText('c17x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('c17x1', 'C17x1')->setRequired('Fill c17x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('c17x2', 'E-mail');
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		\Gen\Forms\Helpers\Helper0::add($form, 'k17a', true);
		if ($this->sk) {
			$form->addText('c17sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c17x0'] ?? ''));
		$this->redirect('this');
	}

}
