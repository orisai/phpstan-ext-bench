<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo13;

final class Coop13Control extends BaseCooperationControl
{

	private Repo13 $repository;

	public function __construct(FormFactory $formFactory, Repo13 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addInteger('c13x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('c13x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('c13x2');
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		\Gen\Forms\Helpers\Helper12::add($form, 'k13a', true);
		if ($this->sk) {
			$form->addText('c13sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c13x0'] ?? ''));
		$this->redirect('this');
	}

}
