<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit6ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit6ControlFactory $editFactory */
$editFactory = $container->getByType(Edit6ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t6x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t6x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t6x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c6x1']->control; ?></td>
<?php $form['s6x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t6x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t6x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c6x4']->control; ?></td>
<?php $form['s6x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t6x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t6x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c6x7']->control; ?></td>
<?php $form['s6x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t6x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t6x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c6x10']->control; ?></td>
<?php $form['s6x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t6x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t6x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c6x13']->control; ?></td>
<?php $form['s6x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t6x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t6x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c6x16']->control; ?></td>
<?php $form['s6x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t6x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t6x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c6x19']->control; ?></td>
<?php $form['s6x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t6x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t6x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c6x22']->control; ?></td>
<?php $form['s6x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t6x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t6x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c6x25']->control; ?></td>
<?php $form['s6x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t6x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t6x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c6x28']->control; ?></td>
<?php $form['s6x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
