<?php declare(strict_types = 1);

namespace Gen\Model;

class Entity406
{

	private string $name = '';

	private string $code = '';

	private int $p0 = 0;

	private bool $p1 = false;

	private ?string $p2 = null;

	private float $p3 = 0.0;

	private string $p4 = '';

	private int $p5 = 0;

	private bool $p6 = false;

	private ?string $p7 = null;

	private float $p8 = 0.0;

	private string $p9 = '';

	private int $p10 = 0;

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

	public function getP0(): int
	{
		return $this->p0;
	}

	public function setP0(int $value): self
	{
		$this->p0 = $value;

		return $this;
	}

	public function getP1(): bool
	{
		return $this->p1;
	}

	public function setP1(bool $value): self
	{
		$this->p1 = $value;

		return $this;
	}

	public function getP2(): ?string
	{
		return $this->p2;
	}

	public function setP2(?string $value): self
	{
		$this->p2 = $value;

		return $this;
	}

	public function getP3(): float
	{
		return $this->p3;
	}

	public function setP3(float $value): self
	{
		$this->p3 = $value;

		return $this;
	}

	public function getP4(): string
	{
		return $this->p4;
	}

	public function setP4(string $value): self
	{
		$this->p4 = $value;

		return $this;
	}

	public function getP5(): int
	{
		return $this->p5;
	}

	public function setP5(int $value): self
	{
		$this->p5 = $value;

		return $this;
	}

	public function getP6(): bool
	{
		return $this->p6;
	}

	public function setP6(bool $value): self
	{
		$this->p6 = $value;

		return $this;
	}

	public function getP7(): ?string
	{
		return $this->p7;
	}

	public function setP7(?string $value): self
	{
		$this->p7 = $value;

		return $this;
	}

	public function getP8(): float
	{
		return $this->p8;
	}

	public function setP8(float $value): self
	{
		$this->p8 = $value;

		return $this;
	}

	public function getP9(): string
	{
		return $this->p9;
	}

	public function setP9(string $value): self
	{
		$this->p9 = $value;

		return $this;
	}

	public function getP10(): int
	{
		return $this->p10;
	}

	public function setP10(int $value): self
	{
		$this->p10 = $value;

		return $this;
	}

}
