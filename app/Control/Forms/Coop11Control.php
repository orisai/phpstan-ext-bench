<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo11;

final class Coop11Control extends BaseCooperationControl
{

	private Repo11 $repository;

	public function __construct(FormFactory $formFactory, Repo11 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addSelect('c11x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('c11x1', 'Flag');
		$form->addInteger('c11x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('c11x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('c11x4');
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'k11a', false);
		if ($this->sk) {
			$form->addText('c11sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c11x0'] ?? ''));
		$this->redirect('this');
	}

}
