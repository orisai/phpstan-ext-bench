<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo14;

final class Coop14Control extends BaseCooperationControl
{

	private Repo14 $repository;

	public function __construct(FormFactory $formFactory, Repo14 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildTypeFields(AppForm $form): void
	{
		$form->addTextArea('c14x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('c14x1');
		$form->addRadioList('c14x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('c14x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$extra = $form->addContainer('extra');
		$extra->addText('note', 'Note');
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'k14a', false);
		if ($this->sk) {
			$form->addText('c14sk', 'SK');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$this->repository->save((string) ($values['c14x0'] ?? ''));
		$this->redirect('this');
	}

}
