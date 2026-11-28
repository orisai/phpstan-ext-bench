<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo2;

final class Form2Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo2 $repository;

	public function __construct(FormFactory $formFactory, Repo2 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addSelect('f2x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f2x1', 'Flag');
		$form->addInteger('f2x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f2x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f2x4');
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g2a', true);
		if ($this->extended) {
			$form->addText('f2ext', 'Extended');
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
