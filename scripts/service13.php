<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit13ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit13ControlFactory $editFactory */
$editFactory = $container->getByType(Edit13ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t13x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t13x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t13x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c13x1']->control; ?></td>
<?php $form['s13x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t13x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t13x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c13x4']->control; ?></td>
<?php $form['s13x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t13x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t13x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c13x7']->control; ?></td>
<?php $form['s13x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t13x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t13x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c13x10']->control; ?></td>
<?php $form['s13x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t13x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t13x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c13x13']->control; ?></td>
<?php $form['s13x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t13x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t13x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c13x16']->control; ?></td>
<?php $form['s13x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t13x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t13x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c13x19']->control; ?></td>
<?php $form['s13x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t13x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t13x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c13x22']->control; ?></td>
<?php $form['s13x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t13x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t13x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c13x25']->control; ?></td>
<?php $form['s13x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t13x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t13x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c13x28']->control; ?></td>
<?php $form['s13x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
