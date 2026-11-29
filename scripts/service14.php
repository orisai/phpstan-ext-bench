<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit14ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit14ControlFactory $editFactory */
$editFactory = $container->getByType(Edit14ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t14x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t14x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t14x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c14x1']->control; ?></td>
<?php $form['s14x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t14x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t14x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c14x4']->control; ?></td>
<?php $form['s14x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t14x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t14x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c14x7']->control; ?></td>
<?php $form['s14x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t14x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t14x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c14x10']->control; ?></td>
<?php $form['s14x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t14x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t14x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c14x13']->control; ?></td>
<?php $form['s14x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t14x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t14x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c14x16']->control; ?></td>
<?php $form['s14x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t14x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t14x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c14x19']->control; ?></td>
<?php $form['s14x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t14x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t14x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c14x22']->control; ?></td>
<?php $form['s14x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t14x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t14x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c14x25']->control; ?></td>
<?php $form['s14x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t14x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t14x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c14x28']->control; ?></td>
<?php $form['s14x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
