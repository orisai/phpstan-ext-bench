<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit11ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit11ControlFactory $editFactory */
$editFactory = $container->getByType(Edit11ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t11x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t11x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t11x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c11x1']->control; ?></td>
<?php $form['s11x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t11x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t11x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c11x4']->control; ?></td>
<?php $form['s11x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t11x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t11x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c11x7']->control; ?></td>
<?php $form['s11x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t11x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t11x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c11x10']->control; ?></td>
<?php $form['s11x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t11x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t11x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c11x13']->control; ?></td>
<?php $form['s11x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t11x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t11x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c11x16']->control; ?></td>
<?php $form['s11x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t11x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t11x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c11x19']->control; ?></td>
<?php $form['s11x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t11x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t11x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c11x22']->control; ?></td>
<?php $form['s11x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t11x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t11x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c11x25']->control; ?></td>
<?php $form['s11x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t11x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t11x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c11x28']->control; ?></td>
<?php $form['s11x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
