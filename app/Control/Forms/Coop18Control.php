<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo18;

final class Coop18Control extends BaseCooperationControl
{

	private Repo18 $repository;

	public function __construct(FormFactory $formFactory, Repo18 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addText('c18x0', 'C18x0')->setRequired('Fill c18x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('c18x1', 'E-mail');
		$form->addSelect('c18x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('c18x3', 'Flag');
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		(new \Gen\Forms\Helpers\Helper7())->add($form, 'k18a', false);
		if ($this->sk) {
			$form->addText('c18sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c18x0'] ?? ''));
		$this->redirect('this');
	}

}
