<?php declare(strict_types = 1);

namespace Gen\Model;

class Entity249
{

	private string $name = '';

	private string $code = '';

	private float $p0 = 0.0;

	private string $p1 = '';

	private int $p2 = 0;

	private bool $p3 = false;

	private ?string $p4 = null;

	private float $p5 = 0.0;

	private string $p6 = '';

	private int $p7 = 0;

	private bool $p8 = false;

	private ?string $p9 = null;

	private float $p10 = 0.0;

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

	public function getP0(): float
	{
		return $this->p0;
	}

	public function setP0(float $value): self
	{
		$this->p0 = $value;

		return $this;
	}

	public function getP1(): string
	{
		return $this->p1;
	}

	public function setP1(string $value): self
	{
		$this->p1 = $value;

		return $this;
	}

	public function getP2(): int
	{
		return $this->p2;
	}

	public function setP2(int $value): self
	{
		$this->p2 = $value;

		return $this;
	}

	public function getP3(): bool
	{
		return $this->p3;
	}

	public function setP3(bool $value): self
	{
		$this->p3 = $value;

		return $this;
	}

	public function getP4(): ?string
	{
		return $this->p4;
	}

	public function setP4(?string $value): self
	{
		$this->p4 = $value;

		return $this;
	}

	public function getP5(): float
	{
		return $this->p5;
	}

	public function setP5(float $value): self
	{
		$this->p5 = $value;

		return $this;
	}

	public function getP6(): string
	{
		return $this->p6;
	}

	public function setP6(string $value): self
	{
		$this->p6 = $value;

		return $this;
	}

	public function getP7(): int
	{
		return $this->p7;
	}

	public function setP7(int $value): self
	{
		$this->p7 = $value;

		return $this;
	}

	public function getP8(): bool
	{
		return $this->p8;
	}

	public function setP8(bool $value): self
	{
		$this->p8 = $value;

		return $this;
	}

	public function getP9(): ?string
	{
		return $this->p9;
	}

	public function setP9(?string $value): self
	{
		$this->p9 = $value;

		return $this;
	}

	public function getP10(): float
	{
		return $this->p10;
	}

	public function setP10(float $value): self
	{
		$this->p10 = $value;

		return $this;
	}

}
