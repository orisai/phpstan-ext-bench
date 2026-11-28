<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo41;

final class Form41Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo41 $repository;

	public function __construct(FormFactory $formFactory, Repo41 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addTextArea('f41x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f41x1');
		$form->addRadioList('f41x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f41x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f41x4', 'F41x4')->setRequired('Fill f41x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f41x5', 'E-mail');
		$form->addSelect('f41x6', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f41x7', 'Flag');
		(new \Gen\Forms\Helpers\Helper7())->add($form, 'g41a', false);
		if ($this->extended) {
			$form->addText('f41ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper14::add($form, 'g41b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f41x0'] ?? ''));
		$this->redirect('this');
	}

}
