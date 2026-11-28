<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo0;

final class Coop0Control extends BaseCooperationControl
{

	private Repo0 $repository;

	public function __construct(FormFactory $formFactory, Repo0 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addText('c0x0', 'C0x0')->setRequired('Fill c0x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('c0x1', 'E-mail');
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		(new \Gen\Forms\Helpers\Helper1())->add($form, 'k0a', false);
		if ($this->sk) {
			$form->addText('c0sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c0x0'] ?? ''));
		$this->redirect('this');
	}

}
