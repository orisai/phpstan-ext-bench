<?php declare(strict_types = 1);

namespace Gen\Control\Forms;

use Gen\Control\BaseControl;
use Gen\Forms\AppForm;
use Gen\Forms\FormFactory;

abstract class BaseCooperationControl extends BaseControl
{

	public bool $sk = false;

	public bool $readOnly = false;

	private FormFactory $formFactory;

	public function __construct(FormFactory $formFactory)
	{
		$this->formFactory = $formFactory;
	}

	abstract protected function buildTypeFields(AppForm $form): void;

	/**
	 * @param array<string, mixed> $values
	 */
	abstract public function formSucceeded(AppForm $form, array $values): void;

	protected function createComponentForm(): AppForm
	{
		$form = $this->formFactory->create();
		$form->addHidden('type', 'cooperation');
		$this->addPerson($form);
		$this->addAddress($form);
		$this->buildTypeFields($form);
		$form->addSubmit('send', 'Save');
		if ($this->readOnly) {
			$form->setDisabled();
		}

		$form->onSuccess[] = [$this, 'formSucceeded'];

		return $form;
	}

	private function addPerson(AppForm $form): void
	{
		$person = $form->addContainer('person');
		$person->addText('title', 'Title');
		$person->addText('name', 'Name')->setRequired();
		if ($this->sk) {
			$form->addText('maiden_name', 'Maiden name')->setRequired();
		}

		$form->addText('birthday', 'Birthday')->setRequired();
	}

	private function addAddress(AppForm $form): void
	{
		$address = $form->addContainer('address');
		$address->addText('street', 'Street')->setRequired();
		$address->addText('city', 'City');
	}

}