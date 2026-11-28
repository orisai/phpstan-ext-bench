<?php declare(strict_types = 1);

namespace Gen\Presenters;

use Gen\Control\MenuControl;
use Nette\Application\UI\Presenter;

abstract class BasePresenter extends Presenter
{

	protected function startup(): void
	{
		parent::startup();
		if (!$this->getUser()->isLoggedIn() && $this->getAction() !== 'default') {
			$this->redirect('Sign:in');
		}
	}

	protected function beforeRender(): void
	{
		parent::beforeRender();
		$this->template->appName = 'Generated';
		$this->template->year = (int) date('Y');
	}

	protected function createComponentMenu(): MenuControl
	{
		$menu = new MenuControl();
		$menu->items = ['default' => 'Home', 'edit' => 'Edit'];

		return $menu;
	}

	public function handleLogout(): void
	{
		$this->getUser()->logout();
		$this->redirect('this');
	}

}