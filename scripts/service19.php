<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit19ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit19ControlFactory $editFactory */
$editFactory = $container->getByType(Edit19ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t19x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t19x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t19x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c19x1']->control; ?></td>
<?php $form['s19x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t19x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t19x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c19x4']->control; ?></td>
<?php $form['s19x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t19x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t19x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c19x7']->control; ?></td>
<?php $form['s19x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t19x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t19x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c19x10']->control; ?></td>
<?php $form['s19x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t19x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t19x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c19x13']->control; ?></td>
<?php $form['s19x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t19x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t19x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c19x16']->control; ?></td>
<?php $form['s19x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t19x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t19x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c19x19']->control; ?></td>
<?php $form['s19x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t19x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t19x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c19x22']->control; ?></td>
<?php $form['s19x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t19x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t19x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c19x25']->control; ?></td>
<?php $form['s19x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t19x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t19x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c19x28']->control; ?></td>
<?php $form['s19x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
