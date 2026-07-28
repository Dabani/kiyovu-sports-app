import { useState, type ReactNode } from 'react';
import { Group, TextInput, Button, Popover, Stack, ActionIcon, Tooltip } from '@mantine/core';
import { IconSearch, IconFileSpreadsheet, IconPrinter, IconPlus, IconFilter } from '@tabler/icons-react';
import { PeriodPicker } from './PeriodPicker';
import type { PeriodParams } from '../../lib/reporting';

interface Props {
  searchValue: string;
  onSearchChange: (value: string) => void;
  onAdd?: () => void;
  addLabel?: string;
  onExport: () => void;
  onPrint: (period: PeriodParams) => void;
  filterSlot?: ReactNode; // module-specific filter dropdowns (base role, status, district, ...)
  canCreate?: boolean;
  canExport?: boolean;
}

/**
 * Requirement #7: "an enhanced list with add new button, edit button,
 * delete button, search button, filtering feature, pagination, export to
 * excel feature, reporting system that allow to print to pdf, with the
 * capability to generate daily/weekly/monthly/quarterly/annual/custom
 * period reports." Built once here; every module's list page composes it
 * with its own columns/filters instead of re-implementing the toolbar.
 */
export function DataTableToolbar({
  searchValue,
  onSearchChange,
  onAdd,
  addLabel = 'Add New',
  onExport,
  onPrint,
  filterSlot,
  canCreate = true,
  canExport = true,
}: Props) {
  const [period, setPeriod] = useState<PeriodParams>({ period: 'monthly' });

  return (
    <Group justify="space-between" mb="md" wrap="wrap">
      <Group gap="xs">
        <TextInput
          placeholder="Search..."
          leftSection={<IconSearch size={16} />}
          value={searchValue}
          onChange={(e) => onSearchChange(e.currentTarget.value)}
          w={260}
        />

        {filterSlot && (
          <Popover width={280} position="bottom-start" shadow="md">
            <Popover.Target>
              <ActionIcon variant="light" color="kiyovuGreen" size="lg">
                <IconFilter size={18} />
              </ActionIcon>
            </Popover.Target>
            <Popover.Dropdown>
              <Stack gap="sm">{filterSlot}</Stack>
            </Popover.Dropdown>
          </Popover>
        )}
      </Group>

      <Group gap="xs">
        {canExport && (
          <Tooltip label="Export to Excel">
            <ActionIcon variant="light" color="green" size="lg" onClick={onExport}>
              <IconFileSpreadsheet size={18} />
            </ActionIcon>
          </Tooltip>
        )}

        {canExport && (
          <Popover width={360} position="bottom-end" shadow="md">
            <Popover.Target>
              <Tooltip label="Print / period report">
                <ActionIcon variant="light" color="gray" size="lg">
                  <IconPrinter size={18} />
                </ActionIcon>
              </Tooltip>
            </Popover.Target>
            <Popover.Dropdown>
              <Stack gap="sm">
                <PeriodPicker value={period} onChange={setPeriod} />
                <Button size="xs" color="kiyovuGreen" onClick={() => onPrint(period)}>
                  Generate PDF
                </Button>
              </Stack>
            </Popover.Dropdown>
          </Popover>
        )}

        {canCreate && onAdd && (
          <Button leftSection={<IconPlus size={16} />} color="kiyovuGreen" onClick={onAdd}>
            {addLabel}
          </Button>
        )}
      </Group>
    </Group>
  );
}
