<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo182;

final class Form182Control extends BaseForm2Control
{

	public bool $extended = false;

	private Repo182 $repository;

	public function __construct(FormFactory $formFactory, Repo182 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function section(\Nette\Forms\Container $form): void
	{
		$form->addSelect('f182x0', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		$form->addCheckbox('f182x1', 'Flag');
		$form->addInteger('f182x2', 'Number')->addRule(\Nette\Forms\Form::Range, null, [0, 100]);
		$form->addTextArea('f182x3', 'Text', 40, 4)->setNullable();
		$form->addHidden('f182x4');
		(new \Gen\Forms\Helpers\Helper15())->add($form, 'g182a', true);
		if ($this->extended) {
			$form->addText('f182ext', 'Extended');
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
