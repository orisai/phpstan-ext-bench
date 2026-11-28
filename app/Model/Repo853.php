<?php declare(strict_types = 1);

namespace Gen\Model;

class Repo853
{

	/** @var array<int, Entity853> */
	private array $items = [];

	private ?Repo854 $next = null;

	/**
	 * @return list<Entity853>
	 */
	public function findAll(): array
	{
		return array_values($this->items);
	}

	public function find(int $id): ?Entity853
	{
		return $this->items[$id] ?? null;
	}

	public function save(string $name): Entity853
	{
		$entity = new Entity853();
		$entity->setName($name);
		$this->items[] = $entity;

		return $entity;
	}

	public function delete(int $id): void
	{
		unset($this->items[$id]);
	}

	public function defaultName(): string
	{
		return 'default';
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy0(string $q = ''): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if ($q === '' || strpos($item->getName(), $q) !== false) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy1(int $limit = 10): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if (count($out) < $limit) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy2(string $q = ''): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if ($q === '' || strpos($item->getName(), $q) !== false) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy3(int $limit = 10): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if (count($out) < $limit) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy4(string $q = ''): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if ($q === '' || strpos($item->getName(), $q) !== false) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy5(int $limit = 10): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if (count($out) < $limit) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy6(string $q = ''): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if ($q === '' || strpos($item->getName(), $q) !== false) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy7(int $limit = 10): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if (count($out) < $limit) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy8(string $q = ''): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if ($q === '' || strpos($item->getName(), $q) !== false) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy9(int $limit = 10): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if (count($out) < $limit) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy10(string $q = ''): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if ($q === '' || strpos($item->getName(), $q) !== false) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy11(int $limit = 10): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if (count($out) < $limit) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy12(string $q = ''): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if ($q === '' || strpos($item->getName(), $q) !== false) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy13(int $limit = 10): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if (count($out) < $limit) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy14(string $q = ''): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if ($q === '' || strpos($item->getName(), $q) !== false) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy15(int $limit = 10): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if (count($out) < $limit) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy16(string $q = ''): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if ($q === '' || strpos($item->getName(), $q) !== false) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy17(int $limit = 10): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if (count($out) < $limit) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy18(string $q = ''): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if ($q === '' || strpos($item->getName(), $q) !== false) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

	/**
	 * @return list<Entity853>
	 */
	public function findBy19(int $limit = 10): array
	{
		$out = [];
		foreach ($this->items as $item) {
			if (count($out) < $limit) {
				$out[] = $item;
			}
		}

		return $this->next !== null && $out === [] ? [] : $out;
	}

}
