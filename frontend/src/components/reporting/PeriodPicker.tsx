import { Group, Select, TextInput } from '@mantine/core';
import { DatePickerInput } from '@mantine/dates';
import type { PeriodParams, PeriodType } from '../../lib/reporting';

interface Props {
  value: PeriodParams;
  onChange: (value: PeriodParams) => void;
}

const PERIOD_OPTIONS: { value: PeriodType; label: string }[] = [
  { value: 'daily', label: 'Daily' },
  { value: 'weekly', label: 'Weekly' },
  { value: 'monthly', label: 'Monthly' },
  { value: 'quarterly', label: 'Quarterly' },
  { value: 'annual', label: 'Annual' },
  { value: 'custom', label: 'Custom range' },
];

/**
 * Shared across every module's report screen (requirement #7: "generate
 * daily reports, weekly reports, monthly reports, quarterly reports,
 * annual reports, and any specific period report").
 */
export function PeriodPicker({ value, onChange }: Props) {
  return (
    <Group gap="xs" wrap="wrap">
      <Select
        label="Period"
        data={PERIOD_OPTIONS}
        value={value.period}
        onChange={(v) => v && onChange({ ...value, period: v as PeriodType })}
        w={160}
      />

      {value.period === 'daily' && (
        <DatePickerInput
          label="Date"
          value={value.date ? new Date(value.date) : null}
          onChange={(d) => onChange({ ...value, date: d ? d.toISOString().slice(0, 10) : undefined })}
          w={160}
        />
      )}

      {value.period === 'weekly' && (
        <DatePickerInput
          label="Week starting"
          value={value.week_start ? new Date(value.week_start) : null}
          onChange={(d) => onChange({ ...value, week_start: d ? d.toISOString().slice(0, 10) : undefined })}
          w={160}
        />
      )}

      {value.period === 'monthly' && (
        <TextInput
          label="Month (YYYY-MM)"
          placeholder="2026-07"
          value={value.month ?? ''}
          onChange={(e) => onChange({ ...value, month: e.currentTarget.value })}
          w={160}
        />
      )}

      {value.period === 'quarterly' && (
        <TextInput
          label="Quarter (YYYY-Q#)"
          placeholder="2026-Q3"
          value={value.quarter ?? ''}
          onChange={(e) => onChange({ ...value, quarter: e.currentTarget.value })}
          w={160}
        />
      )}

      {value.period === 'annual' && (
        <TextInput
          label="Year"
          placeholder="2026"
          value={value.year ?? ''}
          onChange={(e) => onChange({ ...value, year: e.currentTarget.value })}
          w={120}
        />
      )}

      {value.period === 'custom' && (
        <>
          <DatePickerInput
            label="From"
            value={value.from ? new Date(value.from) : null}
            onChange={(d) => onChange({ ...value, from: d ? d.toISOString().slice(0, 10) : undefined })}
            w={150}
          />
          <DatePickerInput
            label="To"
            value={value.to ? new Date(value.to) : null}
            onChange={(d) => onChange({ ...value, to: d ? d.toISOString().slice(0, 10) : undefined })}
            w={150}
          />
        </>
      )}
    </Group>
  );
}
