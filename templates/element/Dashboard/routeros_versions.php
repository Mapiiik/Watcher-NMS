<?php
/**
 * The software the reporting devices run, the most common first.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Enum\MaximumAge $maximum_age
 * @var array{shown: list<array{version: string|null, devices: int}>, others: int} $versions
 */
?>
<?php if ($versions['shown'] === []) : ?>
    <p><?= __('No device has been written to within {0}.', $maximum_age->label()) ?></p>
<?php else : ?>
    <p><?= __('Only the devices the agent has written to within {0} are counted.', $maximum_age->label()) ?></p>
    <table class="dashboard-table">
        <thead>
            <tr>
                <th><?= __('Software Version') ?></th>
                <th><?= __('Devices') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($versions['shown'] as $version) : ?>
                <tr>
                    <td><?= h($version['version'] ?? __x('software version', 'Unknown')) ?></td>
                    <td><?= $this->Number->format($version['devices']) ?></td>
                </tr>
            <?php endforeach ?>
            <?php if ($versions['others'] > 0) : ?>
                <tr>
                    <td><?= __('Other Versions') ?></td>
                    <td><?= $this->Number->format($versions['others']) ?></td>
                </tr>
            <?php endif ?>
        </tbody>
    </table>
<?php endif ?>
