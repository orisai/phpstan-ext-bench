<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit10ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit10ControlFactory $editFactory */
$editFactory = $container->getByType(Edit10ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t10x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t10x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t10x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c10x1']->control; ?></td>
<?php $form['s10x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t10x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t10x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c10x4']->control; ?></td>
<?php $form['s10x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t10x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t10x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c10x7']->control; ?></td>
<?php $form['s10x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t10x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t10x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c10x10']->control; ?></td>
<?php $form['s10x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t10x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t10x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c10x13']->control; ?></td>
<?php $form['s10x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t10x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t10x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c10x16']->control; ?></td>
<?php $form['s10x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t10x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t10x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c10x19']->control; ?></td>
<?php $form['s10x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t10x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t10x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c10x22']->control; ?></td>
<?php $form['s10x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t10x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t10x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c10x25']->control; ?></td>
<?php $form['s10x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t10x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t10x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c10x28']->control; ?></td>
<?php $form['s10x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
