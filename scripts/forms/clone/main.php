<?php declare(strict_types = 1);

use Gen\Control\Forms\Form0Control;
use Gen\Control\Forms\Form0ControlFactory;
use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use Gen\Forms\AppReplicator;
use Nette\ComponentModel\IComponent;
use Nette\NotImplementedException;

function forms_clone_form(): AppForm
{
	$form = new AppForm();
	$form->addText('name');

	return clone $form;
}

function forms_clone_container(AppForm $form): AppContainer
{
	$address = $form->addContainer('address');

	return clone $address;
}

function forms_clone_replicator(AppForm $form): AppReplicator
{
	$rows = $form->addDynamic('rows', function (AppContainer $row): void {
		$row->addText('item');
	});

	return clone $rows;
}

function forms_clone_control(Form0ControlFactory $factory): Form0Control
{
	return clone $factory->create();
}

function forms_clone_component(IComponent $component): IComponent
{
	return clone $component;
}

final class FormsCloneCaught
{

	public static function copy(AppForm $form): ?AppForm
	{
		try {
			return clone $form;
		} catch (NotImplementedException $e) {
			return null;
		}
	}

}
