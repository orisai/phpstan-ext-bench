<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit7ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit7ControlFactory $editFactory */
$editFactory = $container->getByType(Edit7ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t7x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t7x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t7x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c7x1']->control; ?></td>
<?php $form['s7x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t7x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t7x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c7x4']->control; ?></td>
<?php $form['s7x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t7x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t7x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c7x7']->control; ?></td>
<?php $form['s7x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t7x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t7x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c7x10']->control; ?></td>
<?php $form['s7x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t7x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t7x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c7x13']->control; ?></td>
<?php $form['s7x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t7x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t7x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c7x16']->control; ?></td>
<?php $form['s7x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t7x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t7x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c7x19']->control; ?></td>
<?php $form['s7x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t7x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t7x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c7x22']->control; ?></td>
<?php $form['s7x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t7x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t7x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c7x25']->control; ?></td>
<?php $form['s7x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t7x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t7x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c7x28']->control; ?></td>
<?php $form['s7x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
