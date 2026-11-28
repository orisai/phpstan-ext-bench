<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo161;

final class Form161Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo161 $repository;

	public function __construct(FormFactory $formFactory, Repo161 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addText('f161x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f161x1', 'F161x1')->setRequired('Fill f161x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f161x2', 'E-mail');
		$form->addSelect('f161x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f161x4', 'Flag');
		$form->addInteger('f161x5', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f161x6', 'Text', 40, 4)->setNullable();
		$form->addHidden('f161x7');
		(new \Gen\Forms\Helpers\Helper7())->add($form, 'g161a', false);
		if ($this->extended) {
			$form->addText('f161ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper14::add($form, 'g161b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f161x0'] ?? ''));
		$this->redirect('this');
	}

}
