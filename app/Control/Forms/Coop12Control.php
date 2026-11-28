<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo12;

final class Coop12Control extends BaseCooperationControl
{

	private Repo12 $repository;

	public function __construct(FormFactory $formFactory, Repo12 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addCheckbox('c12x0', 'Flag');
		$form->addInteger('c12x1', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		(new \Gen\Forms\Helpers\Helper5())->add($form, 'k12a', false);
		if ($this->sk) {
			$form->addText('c12sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c12x0'] ?? ''));
		$this->redirect('this');
	}

}
