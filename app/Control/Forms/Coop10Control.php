<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo10;

final class Coop10Control extends BaseCooperationControl
{

	private Repo10 $repository;

	public function __construct(FormFactory $formFactory, Repo10 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addEmail('c10x0', 'E-mail');
		$form->addSelect('c10x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('c10x2', 'Flag');
		$form->addInteger('c10x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		(new \Gen\Forms\Helpers\Helper11())->add($form, 'k10a', false);
		if ($this->sk) {
			$form->addText('c10sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c10x0'] ?? ''));
		$this->redirect('this');
	}

}
