<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo164;

final class Form164Control extends BaseForm4Control
{

	public bool $extended = false;

	private Repo164 $repository;

	public function __construct(FormFactory $formFactory, Repo164 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function header(AppForm $form): void
	{
		$form->addText('title164', 'Title')->setRequired();
		\Gen\Forms\Helpers\Helper8::add($form, 'g164a', false);
	}

	protected function row(AppContainer $row): void
	{
		$row->addSelect('f164x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$row->addCheckbox('f164x1', 'Flag');
		$row->addInteger('f164x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$row->addTextArea('f164x3', 'Text', 40, 4)->setNullable();
		$row->addHidden('f164x4');
	}

	public function saveClicked(\Nette\Forms\Controls\SubmitButton $button): void
	{
		$form = $button->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) ($values['title164'] ?? ''));
	}

}
