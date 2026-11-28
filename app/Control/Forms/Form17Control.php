<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo17;

final class Form17Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo17 $repository;

	public function __construct(FormFactory $formFactory, Repo17 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addText('f17x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f17x1', 'F17x1')->setRequired('Fill f17x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f17x2', 'E-mail');
		$form->addSelect('f17x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f17x4', 'Flag');
		$form->addInteger('f17x5', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f17x6', 'Text', 40, 4)->setNullable();
		$form->addHidden('f17x7');
		(new \Gen\Forms\Helpers\Helper19())->add($form, 'g17a', false);
		if ($this->extended) {
			$form->addText('f17ext', 'Extended');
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
