<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo167;

final class Form167Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo167 $repository;

	public function __construct(FormFactory $formFactory, Repo167 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addTextArea('f167x0', 'Text', 40, 4)->setNullable();
		$form->addHidden('f167x1');
		$form->addRadioList('f167x2', 'Choice', [1 => 'One', 2 => 'Two']);
		$form->addText('f167x3', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f167x4', 'F167x4')->setRequired('Fill f167x4.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f167x5', 'E-mail');
		$form->addSelect('f167x6', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f167x7', 'Flag');
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g167a', true);
		if ($this->extended) {
			$form->addText('f167ext', 'Extended');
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
