<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo137;

final class Form137Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo137 $repository;

	public function __construct(FormFactory $formFactory, Repo137 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addSelect('f137x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f137x1', 'Flag');
		$form->addInteger('f137x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f137x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f137x4');
		$form->addRadioList('f137x5', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f137x6', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f137x7', 'F137x7')->setRequired('Fill f137x7.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g137a', false);
		if ($this->extended) {
			$form->addText('f137ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$section = $values['section'] ?? [];
		$this->repository->save((string) json_encode($section));
		$this->redirect('this');
	}

}
