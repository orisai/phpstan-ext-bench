<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo107;

final class Form107Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo107 $repository;

	public function __construct(FormFactory $formFactory, Repo107 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addText('f107x0', 'Code')->addCondition(\Nette\Forms\Form::Filled)->addRule(\Nette\Forms\Form::Pattern, 'Bad', '[A-Z]+');
		$form->addText('f107x1', 'F107x1')->setRequired('Fill f107x1.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f107x2', 'E-mail');
		$form->addSelect('f107x3', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f107x4', 'Flag');
		$form->addInteger('f107x5', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f107x6', 'Text', 40, 4)->setNullable();
		$form->addHidden('f107x7');
		(new \Gen\Forms\Helpers\Helper9())->add($form, 'g107a', true);
		if ($this->extended) {
			$form->addText('f107ext', 'Extended');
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
