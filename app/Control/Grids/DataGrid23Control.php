<?php declare(strict_types = 1);

namespace Gen\Control\Grids;

use Gen\Model\Repo23;
use Nette\Application\UI\Control;
use Vendor\DataGrid\DataGrid;

final class DataGrid23Control extends Control
{

	/** @var array<string, string> */
	private array $states = [];

	private Repo23 $repository;

	public function __construct(Repo23 $repository)
	{
		$this->repository = $repository;
	}

	public function handleExport(): void
	{
		$form = $this['grid']->getForm();
		$values = $form->getValues('array');
		$this->repository->save((string) json_encode($values));
	}

	protected function createComponentGrid(): DataGrid
	{
		$grid = new DataGrid();
		$grid->onFetchData[] = function (DataGrid $grid): void {
			$this->states = array_map('strval', $grid->getActualFilter());
		};
		$grid->addColumnText('c0', 'Column 0')
			->setCustomRender(fn ($row): string => (string) ($row['c0'] ?? ''))
			->setEditableCallback(function ($id, $value): void {
				$this->repository->save((string) $value);
			});
		$grid->addColumnText('c1', 'Column 1')
			->setCustomRender(fn ($row): string => (string) ($row['c1'] ?? ''))
			->setFilterSelect(['' => '', 'a' => 'A'] + $this->states);
		$grid->addColumnText('c2', 'Column 2')
			->setCustomRender(fn ($row): string => (string) ($row['c2'] ?? ''));
		$grid->addColumnText('c3', 'Column 3')
			->setCustomRender(fn ($row): string => (string) ($row['c3'] ?? ''))
			->setEditableCallback(function ($id, $value): void {
				$this->repository->save((string) $value);
			});
		$grid->addColumnText('c4', 'Column 4')
			->setCustomRender(fn ($row): string => (string) ($row['c4'] ?? ''));
		$grid->addColumnText('c5', 'Column 5')
			->setCustomRender(fn ($row): string => (string) ($row['c5'] ?? ''))
			->setFilterSelect(['' => '', 'a' => 'A'] + $this->states);
		$grid->addColumnText('c6', 'Column 6')
			->setCustomRender(fn ($row): string => (string) ($row['c6'] ?? ''))
			->setEditableCallback(function ($id, $value): void {
				$this->repository->save((string) $value);
			});
		$grid->addColumnText('c7', 'Column 7')
			->setCustomRender(fn ($row): string => (string) ($row['c7'] ?? ''));
		$grid->addColumnText('c8', 'Column 8')
			->setCustomRender(fn ($row): string => (string) ($row['c8'] ?? ''));
		$grid->addColumnText('c9', 'Column 9')
			->setCustomRender(fn ($row): string => (string) ($row['c9'] ?? ''))
			->setEditableCallback(function ($id, $value): void {
				$this->repository->save((string) $value);
			})
			->setFilterSelect(['' => '', 'a' => 'A'] + $this->states);
		$grid->addColumnText('c10', 'Column 10')
			->setCustomRender(fn ($row): string => (string) ($row['c10'] ?? ''));
		$grid->addColumnText('c11', 'Column 11')
			->setCustomRender(fn ($row): string => (string) ($row['c11'] ?? ''));
		$grid->render();

		return $grid;
	}

}
