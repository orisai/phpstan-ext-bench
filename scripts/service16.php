<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit16ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit16ControlFactory $editFactory */
$editFactory = $container->getByType(Edit16ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t16x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t16x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t16x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c16x1']->control; ?></td>
<?php $form['s16x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t16x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t16x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c16x4']->control; ?></td>
<?php $form['s16x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t16x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t16x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c16x7']->control; ?></td>
<?php $form['s16x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t16x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t16x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c16x10']->control; ?></td>
<?php $form['s16x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t16x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t16x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c16x13']->control; ?></td>
<?php $form['s16x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t16x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t16x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c16x16']->control; ?></td>
<?php $form['s16x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t16x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t16x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c16x19']->control; ?></td>
<?php $form['s16x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t16x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t16x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c16x22']->control; ?></td>
<?php $form['s16x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t16x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t16x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c16x25']->control; ?></td>
<?php $form['s16x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t16x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t16x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c16x28']->control; ?></td>
<?php $form['s16x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
