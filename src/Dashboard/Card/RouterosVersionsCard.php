<?php
declare(strict_types=1);

namespace App\Dashboard\Card;

use App\Model\Entity\User;
use App\Model\Enum\MaximumAge;
use App\Model\Table\RouterosDevicesTable;
use Dashboard\Card\AbstractDashboardCard;
use Override;

/**
 * The software the devices run, the most common first.
 *
 * Only the devices that report are counted, as what the others ran is only as true as their
 * last reading.
 */
class RouterosVersionsCard extends AbstractDashboardCard
{
    /**
     * How many software versions are named before the rest are counted together.
     */
    private const VERSIONS_SHOWN = 5;

    /**
     * @param \App\Model\Table\RouterosDevicesTable $devices RouterOS devices table.
     */
    public function __construct(private RouterosDevicesTable $devices)
    {
    }

    /**
     * @return string
     */
    #[Override]
    public function id(): string
    {
        return 'routeros_versions';
    }

    /**
     * @return string
     */
    #[Override]
    public function title(): string
    {
        return __('RouterOS Versions');
    }

    /**
     * @return list<string>
     */
    #[Override]
    public function roles(): array
    {
        return User::OFFICE_ROLES;
    }

    /**
     * Fetched on its own, as it counts over the whole inventory.
     *
     * @return bool
     */
    #[Override]
    public function deferred(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function data(): array
    {
        $maximumAge = MaximumAge::FALLBACK;

        return [
            'maximum_age' => $maximumAge,
            'versions' => $this->versions($maximumAge),
        ];
    }

    /**
     * The versions the reporting devices run, the most common first, and how many run anything
     * else.
     *
     * @param \App\Model\Enum\MaximumAge $maximumAge How old a reading may be.
     * @return array{shown: list<array{version: string|null, devices: int}>, others: int}
     */
    private function versions(MaximumAge $maximumAge): array
    {
        $reporting = ['RouterosDevices.modified >' => $maximumAge->since()];
        $query = $this->devices->unhydratedFind()->where($reporting);

        /** @var list<array{version: string|null, devices: int|string}> $rows */
        $rows = $query
            ->select(['version' => 'RouterosDevices.software_version', 'devices' => $query->func()->count('*')])
            ->groupBy(['RouterosDevices.software_version'])
            ->orderBy(['devices' => 'DESC', 'version' => 'ASC'])
            ->limit(self::VERSIONS_SHOWN)
            ->all()
            ->toList();

        $shown = array_map(
            fn(array $row): array => ['version' => $row['version'], 'devices' => (int)$row['devices']],
            $rows,
        );

        return [
            'shown' => $shown,
            'others' => $this->devices->find()->where($reporting)->count()
                - array_sum(array_column($shown, 'devices')),
        ];
    }
}
