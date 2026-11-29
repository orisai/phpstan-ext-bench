<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit4ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit4ControlFactory $editFactory */
$editFactory = $container->getByType(Edit4ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t4x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t4x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t4x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c4x1']->control; ?></td>
<?php $form['s4x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t4x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t4x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c4x4']->control; ?></td>
<?php $form['s4x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t4x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t4x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c4x7']->control; ?></td>
<?php $form['s4x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t4x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t4x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c4x10']->control; ?></td>
<?php $form['s4x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t4x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t4x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c4x13']->control; ?></td>
<?php $form['s4x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t4x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t4x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c4x16']->control; ?></td>
<?php $form['s4x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t4x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t4x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c4x19']->control; ?></td>
<?php $form['s4x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t4x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t4x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c4x22']->control; ?></td>
<?php $form['s4x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t4x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t4x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c4x25']->control; ?></td>
<?php $form['s4x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t4x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t4x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c4x28']->control; ?></td>
<?php $form['s4x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
