<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo71;

final class Form71Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo71 $repository;

	public function __construct(FormFactory $formFactory, Repo71 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addText('f71x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f71x1', 'F71x1')->setRequired('Fill f71x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f71x2', 'E-mail');
		$form->addSelect('f71x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f71x4', 'Flag');
		$form->addInteger('f71x5', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f71x6', 'Text', 40, 4)->setNullable();
		$form->addHidden('f71x7');
		(new \Gen\Forms\Helpers\Helper17())->add($form, 'g71a', false);
		if ($this->extended) {
			$form->addText('f71ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper4::add($form, 'g71b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f71x0'] ?? ''));
		$this->redirect('this');
	}

}
