<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit12ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit12ControlFactory $editFactory */
$editFactory = $container->getByType(Edit12ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t12x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t12x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t12x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c12x1']->control; ?></td>
<?php $form['s12x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t12x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t12x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c12x4']->control; ?></td>
<?php $form['s12x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t12x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t12x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c12x7']->control; ?></td>
<?php $form['s12x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t12x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t12x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c12x10']->control; ?></td>
<?php $form['s12x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t12x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t12x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c12x13']->control; ?></td>
<?php $form['s12x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t12x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t12x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c12x16']->control; ?></td>
<?php $form['s12x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t12x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t12x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c12x19']->control; ?></td>
<?php $form['s12x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t12x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t12x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c12x22']->control; ?></td>
<?php $form['s12x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t12x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t12x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c12x25']->control; ?></td>
<?php $form['s12x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t12x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t12x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c12x28']->control; ?></td>
<?php $form['s12x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
