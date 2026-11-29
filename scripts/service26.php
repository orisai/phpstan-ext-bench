<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit26ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit26ControlFactory $editFactory */
$editFactory = $container->getByType(Edit26ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t26x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t26x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t26x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c26x1']->control; ?></td>
<?php $form['s26x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t26x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t26x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c26x4']->control; ?></td>
<?php $form['s26x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t26x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t26x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c26x7']->control; ?></td>
<?php $form['s26x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t26x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t26x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c26x10']->control; ?></td>
<?php $form['s26x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t26x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t26x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c26x13']->control; ?></td>
<?php $form['s26x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t26x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t26x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c26x16']->control; ?></td>
<?php $form['s26x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t26x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t26x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c26x19']->control; ?></td>
<?php $form['s26x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t26x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t26x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c26x22']->control; ?></td>
<?php $form['s26x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t26x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t26x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c26x25']->control; ?></td>
<?php $form['s26x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t26x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t26x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c26x28']->control; ?></td>
<?php $form['s26x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
