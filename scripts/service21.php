<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit21ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit21ControlFactory $editFactory */
$editFactory = $container->getByType(Edit21ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t21x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t21x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t21x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c21x1']->control; ?></td>
<?php $form['s21x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t21x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t21x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c21x4']->control; ?></td>
<?php $form['s21x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t21x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t21x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c21x7']->control; ?></td>
<?php $form['s21x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t21x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t21x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c21x10']->control; ?></td>
<?php $form['s21x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t21x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t21x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c21x13']->control; ?></td>
<?php $form['s21x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t21x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t21x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c21x16']->control; ?></td>
<?php $form['s21x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t21x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t21x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c21x19']->control; ?></td>
<?php $form['s21x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t21x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t21x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c21x22']->control; ?></td>
<?php $form['s21x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t21x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t21x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c21x25']->control; ?></td>
<?php $form['s21x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t21x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t21x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c21x28']->control; ?></td>
<?php $form['s21x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
