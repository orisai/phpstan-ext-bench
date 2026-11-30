<?php declare(strict_types = 1);

namespace Gen\Control;

use Nette\Bridges\ApplicationLatte\Template;

final class Typed0Template extends Template
{

	public string $heading;

	/** @var array<string, string> */
	public array $items;

	public ?string $note = null;

}
