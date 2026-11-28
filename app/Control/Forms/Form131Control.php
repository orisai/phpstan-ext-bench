<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo131;

final class Form131Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo131 $repository;

	public function __construct(FormFactory $formFactory, Repo131 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addTextArea('f131x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f131x1');
		$form->addRadioList('f131x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f131x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f131x4', 'F131x4')->setRequired('Fill f131x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f131x5', 'E-mail');
		$form->addSelect('f131x6', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f131x7', 'Flag');
		(new \Gen\Forms\Helpers\Helper17())->add($form, 'g131a', false);
		if ($this->extended) {
			$form->addText('f131ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper4::add($form, 'g131b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f131x0'] ?? ''));
		$this->redirect('this');
	}

}
