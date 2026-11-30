<?php declare(strict_types = 1);

namespace Gen\Control;

use Nette\Bridges\ApplicationLatte\Template;

final class Typed1Template extends Template
{

	public string $heading;

	public int $count;

	public string $footer;

}
