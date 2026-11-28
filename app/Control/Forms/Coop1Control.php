<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo1;

final class Coop1Control extends BaseCooperationControl
{

	private Repo1 $repository;

	public function __construct(FormFactory $formFactory, Repo1 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addEmail('c1x0', 'E-mail');
		$form->addSelect('c1x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('c1x2', 'Flag');
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		\Gen\Forms\Helpers\Helper8::add($form, 'k1a', false);
		if ($this->sk) {
			$form->addText('c1sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c1x0'] ?? ''));
		$this->redirect('this');
	}

}
