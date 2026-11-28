<?php declare(strict_types = 1);

namespace Gen\Forms;

use Nette\Localization\Translator;

final class FormFactory
{

	private ?Translator $translator;

	public function __construct(?Translator $translator = null)
	{
		$this->translator = $translator;
	}

	public function create(): AppForm
	{
		$form = new AppForm();
		$form->setTranslator($this->translator);
		$form->addProtection('Expired, send again.');

		return $form;
	}

	public function createPlain(): AppForm
	{
		$form = new AppForm();
		$form->setTranslator($this->translator);

		return $form;
	}

}