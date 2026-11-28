<?php declare(strict_types = 1);

namespace Gen\Model;

class Entity247
{

	private string $name = '';

	private string $code = '';

	private bool $p0 = false;

	private ?string $p1 = null;

	private float $p2 = 0.0;

	private string $p3 = '';

	private int $p4 = 0;

	private bool $p5 = false;

	private ?string $p6 = null;

	private float $p7 = 0.0;

	private string $p8 = '';

	private int $p9 = 0;

	private bool $p10 = false;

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

	public function getP0(): bool
	{
		return $this->p0;
	}

	public function setP0(bool $value): self
	{
		$this->p0 = $value;

		return $this;
	}

	public function getP1(): ?string
	{
		return $this->p1;
	}

	public function setP1(?string $value): self
	{
		$this->p1 = $value;

		return $this;
	}

	public function getP2(): float
	{
		return $this->p2;
	}

	public function setP2(float $value): self
	{
		$this->p2 = $value;

		return $this;
	}

	public function getP3(): string
	{
		return $this->p3;
	}

	public function setP3(string $value): self
	{
		$this->p3 = $value;

		return $this;
	}

	public function getP4(): int
	{
		return $this->p4;
	}

	public function setP4(int $value): self
	{
		$this->p4 = $value;

		return $this;
	}

	public function getP5(): bool
	{
		return $this->p5;
	}

	public function setP5(bool $value): self
	{
		$this->p5 = $value;

		return $this;
	}

	public function getP6(): ?string
	{
		return $this->p6;
	}

	public function setP6(?string $value): self
	{
		$this->p6 = $value;

		return $this;
	}

	public function getP7(): float
	{
		return $this->p7;
	}

	public function setP7(float $value): self
	{
		$this->p7 = $value;

		return $this;
	}

	public function getP8(): string
	{
		return $this->p8;
	}

	public function setP8(string $value): self
	{
		$this->p8 = $value;

		return $this;
	}

	public function getP9(): int
	{
		return $this->p9;
	}

	public function setP9(int $value): self
	{
		$this->p9 = $value;

		return $this;
	}

	public function getP10(): bool
	{
		return $this->p10;
	}

	public function setP10(bool $value): self
	{
		$this->p10 = $value;

		return $this;
	}

}
