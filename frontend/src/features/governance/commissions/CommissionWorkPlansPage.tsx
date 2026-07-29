import { useEffect, useState, useCallback } from 'react';
import { Title, Badge, Group, Paper, Stack, Modal, Button, Select, NumberInput, Text } from '@mantine/core';
import { DataTable } from 'mantine-datatable';
import { useForm } from '@mantine/form';
import { useDisclosure } from '@mantine/hooks';
import { notifications } from '@mantine/notifications';
import { IconCheck } from '@tabler/icons-react';
import { apiClient } from '../../../lib/apiClient';
import { DataTableToolbar } from '../../../components/reporting/DataTableToolbar';
import { RichTextField } from '../../../components/forms/RichTextField';
import { useLookupOptions } from '../../../lib/useLookupOptions';

interface PlanRow {
  id: number;
  unit: { name_en: string };
  year: number;
  status: { code: string; name_en: string };
  budget_estimate: number | null;
}

const PAGE_SIZE = 15;

export default function CommissionWorkPlansPage() {
  const [records, setRecords] = useState<PlanRow[]>([]);
  const [total, setTotal] = useState(0);
  const [page, setPage] = useState(1);
  const [loading, setLoading] = useState(false);
  const [opened, { open, close }] = useDisclosure(false);
  const { options: unitOptions } = useLookupOptions('organizational-units');
  const { options: statusOptions } = useLookupOptions('work-plan-statuses');

  const form = useForm({
    initialValues: {
      organizational_unit_id: '', year: new Date().getFullYear(), objectives: '', key_activities: '',
      budget_estimate: 0, status_id: '',
    },
  });

  const fetchData = useCallback(async () => {
    setLoading(true);
    try {
      const { data } = await apiClient.get('/governance/work-plans', { params: { page, per_page: PAGE_SIZE } });
      setRecords(data.data);
      setTotal(data.total ?? data.data.length);
    } finally {
      setLoading(false);
    }
  }, [page]);

  useEffect(() => { fetchData(); }, [fetchData]);

  const handleSubmit = form.onSubmit(async (values) => {
    try {
      await apiClient.post('/governance/work-plans', {
        ...values,
        organizational_unit_id: Number(values.organizational_unit_id),
        status_id: Number(values.status_id),
      });
      notifications.show({ color: 'green', message: 'Work plan submitted.' });
      close();
      form.reset();
      fetchData();
    } catch {
      notifications.show({ color: 'red', title: 'Error', message: 'Could not submit work plan (one plan per commission per year).' });
    }
  });

  const approve = async (id: number) => {
    await apiClient.post(`/governance/work-plans/${id}/approve`);
    notifications.show({ color: 'green', message: 'Work plan approved.' });
    fetchData();
  };

  return (
    <Stack>
      <Group justify="space-between">
        <Title order={2}>Permanent Commissions — Work Plans</Title>
        <Badge color="kiyovuGreen">{total} plans</Badge>
      </Group>
      <Text c="dimmed" size="sm">
        Commission meetings and minutes are managed on the shared Meetings screen, filtered to
        each commission; this page tracks the annual objectives/budget artifact (Form COMM-001).
      </Text>

      <Paper withBorder p="md" radius="md">
        <DataTableToolbar
          searchValue=""
          onSearchChange={() => undefined}
          onAdd={open}
          addLabel="New Work Plan"
          onExport={() => notifications.show({ message: 'Export available from Bundle 3 onward for this module.' })}
          onPrint={() => notifications.show({ message: 'Report available from Bundle 3 onward for this module.' })}
          canExport={false}
        />

        <DataTable<PlanRow>
          minHeight={300}
          withTableBorder={false}
          borderRadius="md"
          striped
          highlightOnHover
          fetching={loading}
          records={records}
          totalRecords={total}
          recordsPerPage={PAGE_SIZE}
          page={page}
          onPageChange={setPage}
          columns={[
            { accessor: 'unit.name_en', title: 'Commission' },
            { accessor: 'year', title: 'Year' },
            { accessor: 'budget_estimate', title: 'Budget Estimate', render: (r) => r.budget_estimate ? `RWF ${Number(r.budget_estimate).toLocaleString()}` : '—' },
            {
              accessor: 'status',
              title: 'Status',
              render: (r) => <Badge variant="light" color={r.status.code === 'approved' ? 'green' : 'yellow'}>{r.status.name_en}</Badge>,
            },
            {
              accessor: 'actions',
              title: '',
              textAlign: 'right',
              render: (r) => r.status.code === 'submitted' ? (
                <Button size="xs" variant="light" color="green" leftSection={<IconCheck size={14} />} onClick={() => approve(r.id)}>
                  Approve
                </Button>
              ) : null,
            },
          ]}
        />
      </Paper>

      <Modal opened={opened} onClose={close} title="New Commission Work Plan" size="lg">
        <form onSubmit={handleSubmit}>
          <Stack gap="sm">
            <Select label="Commission" data={unitOptions} searchable required {...form.getInputProps('organizational_unit_id')} />
            <NumberInput label="Year" required min={2020} max={2100} {...form.getInputProps('year')} />
            <RichTextField label="Objectives" value={form.values.objectives} onChange={(html) => form.setFieldValue('objectives', html)} />
            <RichTextField label="Key activities" value={form.values.key_activities} onChange={(html) => form.setFieldValue('key_activities', html)} />
            <NumberInput label="Budget estimate (RWF)" min={0} {...form.getInputProps('budget_estimate')} />
            <Select label="Status" data={statusOptions} required {...form.getInputProps('status_id')} />
            <Group justify="flex-end">
              <Button variant="default" onClick={close}>Cancel</Button>
              <Button type="submit" color="kiyovuGreen">Submit</Button>
            </Group>
          </Stack>
        </form>
      </Modal>
    </Stack>
  );
}
