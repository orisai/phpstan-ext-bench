<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo101;

final class Form101Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo101 $repository;

	public function __construct(FormFactory $formFactory, Repo101 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addSelect('f101x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f101x1', 'Flag');
		$form->addInteger('f101x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f101x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f101x4');
		$form->addRadioList('f101x5', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f101x6', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f101x7', 'F101x7')->setRequired('Fill f101x7.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		(new \Gen\Forms\Helpers\Helper7())->add($form, 'g101a', false);
		if ($this->extended) {
			$form->addText('f101ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper14::add($form, 'g101b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f101x0'] ?? ''));
		$this->redirect('this');
	}

}
