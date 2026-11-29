<?php declare(strict_types = 1);

use Gen\Control\Scripts\Edit18ControlFactory;

require_once __DIR__ . '/bootstrap.php';

/**
 * Dependencies from bootstrap
 *
 * @var \Nette\DI\Container $container
 */

/** @var Edit18ControlFactory $editFactory */
$editFactory = $container->getByType(Edit18ControlFactory::class);
$form = $editFactory->create()
	->createForm(isset($_GET['id']) ? (int) $_GET['id'] : null);

if ($form->isSuccess()) {
	$values = $form->getValues('array');
	echo htmlspecialchars((string) $values['t18x0']);
	exit;
}

$form->render('begin');
?>
<table>
<tr><td><?php echo $form['t18x0']->getControlPart(); ?></td><td><?php echo ($label = $form['t18x0']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c18x1']->control; ?></td>
<?php $form['s18x2']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t18x3']->getControlPart(); ?></td><td><?php echo ($label = $form['t18x3']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c18x4']->control; ?></td>
<?php $form['s18x5']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t18x6']->getControlPart(); ?></td><td><?php echo ($label = $form['t18x6']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c18x7']->control; ?></td>
<?php $form['s18x8']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t18x9']->getControlPart(); ?></td><td><?php echo ($label = $form['t18x9']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c18x10']->control; ?></td>
<?php $form['s18x11']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t18x12']->getControlPart(); ?></td><td><?php echo ($label = $form['t18x12']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c18x13']->control; ?></td>
<?php $form['s18x14']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t18x15']->getControlPart(); ?></td><td><?php echo ($label = $form['t18x15']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c18x16']->control; ?></td>
<?php $form['s18x17']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t18x18']->getControlPart(); ?></td><td><?php echo ($label = $form['t18x18']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c18x19']->control; ?></td>
<?php $form['s18x20']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t18x21']->getControlPart(); ?></td><td><?php echo ($label = $form['t18x21']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c18x22']->control; ?></td>
<?php $form['s18x23']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t18x24']->getControlPart(); ?></td><td><?php echo ($label = $form['t18x24']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c18x25']->control; ?></td>
<?php $form['s18x26']->setItems(['a' => 'A', 'b' => 'B']); ?>
<td><?php echo $form['t18x27']->getControlPart(); ?></td><td><?php echo ($label = $form['t18x27']->getLabelPart()) !== null ? $label->addClass('title') : ''; ?></td>
<td><?php echo $form['c18x28']->control; ?></td>
<?php $form['s18x29']->setItems(['a' => 'A', 'b' => 'B']); ?></tr>
</table>
<?php
echo $form['action']->getControl();
echo $form['save']->getControl();
$form->render('end');
