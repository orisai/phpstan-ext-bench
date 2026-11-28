<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo3;

final class Coop3Control extends BaseCooperationControl
{

	private Repo3 $repository;

	public function __construct(FormFactory $formFactory, Repo3 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addCheckbox('c3x0', 'Flag');
		$form->addInteger('c3x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('c3x2', 'Text', 40, 4)->setNullable();
		$form->addHidden('c3x3');
		$form->addRadioList('c3x4', 'Choice', [1 => 'One', 2 => 'Two']);
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'k3a', true);
		if ($this->sk) {
			$form->addText('c3sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c3x0'] ?? ''));
		$this->redirect('this');
	}

}
