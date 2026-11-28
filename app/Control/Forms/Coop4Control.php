<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo4;

final class Coop4Control extends BaseCooperationControl
{

	private Repo4 $repository;

	public function __construct(FormFactory $formFactory, Repo4 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addInteger('c4x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('c4x1', 'Text', 40, 4)->setNullable();
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'k4a', true);
		if ($this->sk) {
			$form->addText('c4sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c4x0'] ?? ''));
		$this->redirect('this');
	}

}
