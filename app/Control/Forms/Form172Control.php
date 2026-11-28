<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo172;

final class Form172Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo172 $repository;

	public function __construct(FormFactory $formFactory, Repo172 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addEmail('f172x0', 'E-mail');
		$form->addSelect('f172x1', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f172x2', 'Flag');
		$form->addInteger('f172x3', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f172x4', 'Text', 40, 4)->setNullable();
		$form->addHidden('f172x5');
		$form->addRadioList('f172x6', 'Choice', [1 => 'One', 2 => 'Two']);
		\Gen\Forms\Helpers\Helper4::add($form, 'g172a', false);
		if ($this->extended) {
			$form->addText('f172ext', 'Extended');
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
