<?php
/**
 * The last month and this one, side by side.
 *
 * @var \App\View\AppView $this
 * @var list<\Cake\I18n\DateTime> $months
 * @var \App\Model\Enum\MaximumAge $maximum_age
 * @var list<array{title: string, rows: list<array{title: string, values: list<int|null>, urls?: array<int, array<string|int, mixed>>}>}> $groups
 */
?>
<table class="dashboard-table">
    <thead>
        <tr>
            <th></th>
            <?php foreach ($months as $month) : ?>
                <th><?= h($month->i18nFormat('LLLL yyyy')) ?></th>
            <?php endforeach ?>
        </tr>
    </thead>
    <?php foreach ($groups as $group) : ?>
        <tbody>
            <tr>
                <th colspan="<?= count($months) + 1 ?>"><?= h($group['title']) ?></th>
            </tr>
            <?php foreach ($group['rows'] as $row) : ?>
                <tr>
                    <td><?= h($row['title']) ?></td>
                    <?php foreach ($row['values'] as $i => $value) : ?>
                        <?php if ($value === null) : ?>
                            <td>–</td>
                        <?php elseif (isset($row['urls'][$i])) : ?>
                            <td><?= $this->Html->link($this->Number->format($value), $row['urls'][$i]) ?></td>
                        <?php else : ?>
                            <td><?= $this->Number->format($value) ?></td>
                        <?php endif ?>
                    <?php endforeach ?>
                </tr>
            <?php endforeach ?>
        </tbody>
    <?php endforeach ?>
</table>
<p class="dashboard-hint">
    <?= __('A device reports when the agent has written to it within {0}.', $maximum_age->label()) ?>
</p>
