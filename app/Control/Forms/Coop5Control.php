<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo5;

final class Coop5Control extends BaseCooperationControl
{

	private Repo5 $repository;

	public function __construct(FormFactory $formFactory, Repo5 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addTextArea('c5x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('c5x1');
		$form->addRadioList('c5x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		\Gen\Forms\Helpers\Helper16::add($form, 'k5a', false);
		if ($this->sk) {
			$form->addText('c5sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c5x0'] ?? ''));
		$this->redirect('this');
	}

}
