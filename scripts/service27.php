<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit27ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit27ControlFactory $editFactory */
$editFactory = $container->getByType(Edit27ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t27x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t27x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t27x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c27x1']->control; ?></td>
<?php $form['s27x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t27x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t27x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c27x4']->control; ?></td>
<?php $form['s27x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t27x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t27x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c27x7']->control; ?></td>
<?php $form['s27x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t27x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t27x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c27x10']->control; ?></td>
<?php $form['s27x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t27x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t27x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c27x13']->control; ?></td>
<?php $form['s27x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t27x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t27x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c27x16']->control; ?></td>
<?php $form['s27x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t27x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t27x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c27x19']->control; ?></td>
<?php $form['s27x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t27x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t27x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c27x22']->control; ?></td>
<?php $form['s27x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t27x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t27x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c27x25']->control; ?></td>
<?php $form['s27x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t27x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t27x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c27x28']->control; ?></td>
<?php $form['s27x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
