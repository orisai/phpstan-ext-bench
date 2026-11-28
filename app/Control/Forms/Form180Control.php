<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;
use Gen\Model\Repo180;

final class Form180Control extends BaseForm0Control
{

	public bool $extended = false;

	private Repo180 $repository;

	public function __construct(FormFactory $formFactory, Repo180 $repository)
	{
		parent::__construct($formFactory);
		$this->repository = $repository;
	}

	protected function configure(AppForm $form): void
	{
		$form->addText('f180x0', 'F180x0')->setRequired('Fill f180x0.')->addRule(\Nette\Forms\Form::MaxLength, null, 120);
		$form->addEmail('f180x1', 'E-mail');
		$form->addSelect('f180x2', 'Pick', ['a' => 'A', 'b' => 'B', 'c' => 'C'])->setPrompt('-');
		\Gen\Forms\Helpers\Helper0::add($form, 'g180a', true);
		(new \Gen\Forms\Helpers\Helper3())->add($form, 'g180b', true);
		if ($this->extended) {
			$form->addText('f180ext', 'Extended');
		}
	}

	/**
	 * @param array<string, mixed> $values
	 */
	public function formSucceeded(AppForm $form, array $values): void
	{
		$name = $values['f180x0'] ?? null;
		if ($form['f180x0']->getValue() !== null && $name !== null) {
			$this->repository->save((string) $name);
		}

		$this->flashMessage('Saved');
		$this->redirect('this');
	}

}
