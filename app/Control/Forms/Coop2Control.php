<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo2;

final class Coop2Control extends BaseCooperationControl
{

	private Repo2 $repository;

	public function __construct(FormFactory $formFactory, Repo2 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addSelect('c2x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('c2x1', 'Flag');
		$form->addInteger('c2x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('c2x3', 'Text', 40, 4)->setNullable();
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'k2a', true);
		if ($this->sk) {
			$form->addText('c2sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c2x0'] ?? ''));
		$this->redirect('this');
	}

}
