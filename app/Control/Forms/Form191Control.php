<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo191;

final class Form191Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo191 $repository;

	public function __construct(FormFactory $formFactory, Repo191 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addSelect('f191x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f191x1', 'Flag');
		$form->addInteger('f191x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f191x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f191x4');
		$form->addRadioList('f191x5', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f191x6', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f191x7', 'F191x7')->setRequired('Fill f191x7.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		(new \Gen\Forms\Helpers\Helper17())->add($form, 'g191a', false);
		if ($this->extended) {
			$form->addText('f191ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper4::add($form, 'g191b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f191x0'] ?? ''));
		$this->redirect('this');
	}

}
