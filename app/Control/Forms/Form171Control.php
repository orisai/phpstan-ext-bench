<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo171;

final class Form171Control extends BaseForm1Control
{

	public bool $extended = false;

	private Repo171 $repository;

	public function __construct(FormFactory $formFactory, Repo171 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function buildMain(AppForm $form): void
	{
		$form->addText('f171x0', 'F171x0')->setRequired('Fill f171x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f171x1', 'E-mail');
		$form->addSelect('f171x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f171x3', 'Flag');
		$form->addInteger('f171x4', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f171x5', 'Text', 40, 4)->setNullable();
		(new \Gen\Forms\Helpers\Helper17())->add($form, 'g171a', false);
		if ($this->extended) {
			$form->addText('f171ext', 'Extended');
		}
	}

	protected function buildDetails(AppForm $form): void
	{
		parent::buildDetails($form);
		\Gen\Forms\Helpers\Helper4::add($form, 'g171b', false);
	}

	/**
	 * @param array<string, mixed> $values
	 */
	protected function saved(array $values): void
	{
		$this->repository->save((string) ($values['f171x0'] ?? ''));
		$this->redirect('this');
	}

}
