<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo166;

final class Form166Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo166 $repository;

	public function __construct(FormFactory $formFactory, Repo166 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addInteger('f166x0', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f166x1', 'Text', 40, 4)->setNullable();
		$form->addHidden('f166x2');
		$form->addRadioList('f166x3', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f166x4', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f166x5', 'F166x5')->setRequired('Fill f166x5.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f166x6', 'E-mail');
		\Gen\Forms\Helpers\Helper2::add($form, 'g166a', false);
		if ($this->extended) {
			$form->addText('f166ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g166b', true);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f166x0'] ?? ''));
		$this->redirect('this');
	}

}
