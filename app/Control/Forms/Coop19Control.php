<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo19;

final class Coop19Control extends BaseCooperationControl
{

	private Repo19 $repository;

	public function __construct(FormFactory $formFactory, Repo19 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addEmail('c19x0', 'E-mail');
		$form->addSelect('c19x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('c19x2', 'Flag');
		$form->addInteger('c19x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('c19x4', 'Text', 40, 4)->setNullable();
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'k19a', true);
		if ($this->sk) {
			$form->addText('c19sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c19x0'] ?? ''));
		$this->redirect('this');
	}

}
