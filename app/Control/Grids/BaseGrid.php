<?php declare(strict_types = 1);

namespace Gen\Control\Grids;

use Gen\Control\BaseControl;
use Gen\Forms\AppForm;

abstract class BaseGrid extends BaseControl
{

	/** @var array<callable(self): void> */
	public array $onReload = [];

	/** @var array<string, string> */
	protected array $columns = [];

	protected int $page = 1;

	public function handlePage(int $page): void
	{
		$this->page = $page;
		$this->redrawControl('rows');
	}

	public function handleReload(): void
	{
		$this->onReload($this);
	}

	protected function createComponentFilter(): AppForm
	{
		$form = new AppForm();
		$form->addText('q', 'Search');
		foreach ($this->columns as $name => $label) {
			$form->addCheckbox('show_' . $name, $label);
		}

		$form->addSubmit('filter', 'Filter');
		$form->onSuccess[] = function (AppForm $form, array $values): void {
			$this->page = 1;
			$this->redrawControl('rows');
		};

		return $form;
	}

	public function addColumn(string $name, string $label): self
	{
		$this->columns[$name] = $label;

		return $this;
	}

	/**
	 * @return list<array<string, mixed>>
	 */
	abstract protected function rows(): array;

	public function render(): void
	{
		$this->template->rows = $this->rows();
		$this->template->columns = $this->columns;
		$this->template->page = $this->page;
		parent::render();
	}

}