<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit20ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit20ControlFactory $editFactory */
$editFactory = $container->getByType(Edit20ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t20x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t20x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t20x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c20x1']->control; ?></td>
<?php $form['s20x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t20x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t20x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c20x4']->control; ?></td>
<?php $form['s20x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t20x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t20x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c20x7']->control; ?></td>
<?php $form['s20x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t20x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t20x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c20x10']->control; ?></td>
<?php $form['s20x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t20x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t20x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c20x13']->control; ?></td>
<?php $form['s20x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t20x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t20x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c20x16']->control; ?></td>
<?php $form['s20x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t20x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t20x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c20x19']->control; ?></td>
<?php $form['s20x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t20x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t20x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c20x22']->control; ?></td>
<?php $form['s20x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t20x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t20x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c20x25']->control; ?></td>
<?php $form['s20x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t20x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t20x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c20x28']->control; ?></td>
<?php $form['s20x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
