<?php declare(strict_types = 1);

namespace Gen\Control\Grids;

use Gen\Model\Repo59;

final class Grid59Control extends BaseGrid
{

	private Repo59 $repository;

	public function __construct(Repo59 $repository)
	{
		$this->repository = $repository;
		$this->addColumn('c0', 'Column 0');
		$this->addColumn('c1', 'Column 1');
		$this->addColumn('c2', 'Column 2');
		$this->addColumn('c3', 'Column 3');
		$this->addColumn('c4', 'Column 4');
		$this->addColumn('c5', 'Column 5');
	}

	protected function rows(): array
	{
		$rows = [];
		foreach ($this->repository->findAll() as $entity) {
			$rows[] = ['c0' => $entity->getName(), 'c1' => $entity->getCode()];
		}

		return $rows;
	}

	public function handleDelete(int $id): void
	{
		$this->repository->delete($id);
		$this->onReload($this);
	}

}
