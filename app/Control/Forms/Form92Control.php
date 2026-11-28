<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo92;

final class Form92Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo92 $repository;

	public function __construct(FormFactory $formFactory, Repo92 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addSelect('f92x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f92x1', 'Flag');
		$form->addInteger('f92x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f92x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f92x4');
		\Gen\Forms\Helpers\Helper4::add($form, 'g92a', false);
		if ($this->extended) {
			$form->addText('f92ext', 'Extended');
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
