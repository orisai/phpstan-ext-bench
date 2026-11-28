<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo9;

final class Coop9Control extends BaseCooperationControl
{

	private Repo9 $repository;

	public function __construct(FormFactory $formFactory, Repo9 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addText('c9x0', 'C9x0')->setRequired('Fill c9x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('c9x1', 'E-mail');
		$form->addSelect('c9x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		\Gen\Forms\Helpers\Helper4::add($form, 'k9a', false);
		if ($this->sk) {
			$form->addText('c9sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c9x0'] ?? ''));
		$this->redirect('this');
	}

}
