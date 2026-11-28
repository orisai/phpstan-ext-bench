<?php declare(strict_types = 1);

namespace Gen\Model;

class Entity608
{

	private string $name = '';

	private string $code = '';

	private ?string $p0 = null;

	private float $p1 = 0.0;

	private string $p2 = '';

	private int $p3 = 0;

	private bool $p4 = false;

	private ?string $p5 = null;

	private float $p6 = 0.0;

	private string $p7 = '';

	private int $p8 = 0;

	private bool $p9 = false;

	private ?string $p10 = null;

	public function getName(): string
	{
		return $this->name;
	}

	public function setName(string $name): void
	{
		$this->name = $name;
	}

	public function getCode(): string
	{
		return $this->code !== '' ? $this->code : strtoupper(substr($this->name, 0, 3));
	}

	public function getP0(): ?string
	{
		return $this->p0;
	}

	public function setP0(?string $value): self
	{
		$this->p0 = $value;

		return $this;
	}

	public function getP1(): float
	{
		return $this->p1;
	}

	public function setP1(float $value): self
	{
		$this->p1 = $value;

		return $this;
	}

	public function getP2(): string
	{
		return $this->p2;
	}

	public function setP2(string $value): self
	{
		$this->p2 = $value;

		return $this;
	}

	public function getP3(): int
	{
		return $this->p3;
	}

	public function setP3(int $value): self
	{
		$this->p3 = $value;

		return $this;
	}

	public function getP4(): bool
	{
		return $this->p4;
	}

	public function setP4(bool $value): self
	{
		$this->p4 = $value;

		return $this;
	}

	public function getP5(): ?string
	{
		return $this->p5;
	}

	public function setP5(?string $value): self
	{
		$this->p5 = $value;

		return $this;
	}

	public function getP6(): float
	{
		return $this->p6;
	}

	public function setP6(float $value): self
	{
		$this->p6 = $value;

		return $this;
	}

	public function getP7(): string
	{
		return $this->p7;
	}

	public function setP7(string $value): self
	{
		$this->p7 = $value;

		return $this;
	}

	public function getP8(): int
	{
		return $this->p8;
	}

	public function setP8(int $value): self
	{
		$this->p8 = $value;

		return $this;
	}

	public function getP9(): bool
	{
		return $this->p9;
	}

	public function setP9(bool $value): self
	{
		$this->p9 = $value;

		return $this;
	}

	public function getP10(): ?string
	{
		return $this->p10;
	}

	public function setP10(?string $value): self
	{
		$this->p10 = $value;

		return $this;
	}

}
