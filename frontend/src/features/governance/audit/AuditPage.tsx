import { useEffect, useState, useCallback } from 'react';
import {
  Title, Badge, Group, Paper, Stack, Modal, Button, TextInput, Textarea, Table, Text, ActionIcon, Tooltip, Select,
} from '@mantine/core';
import { DatePickerInput } from '@mantine/dates';
import { DataTable } from 'mantine-datatable';
import { useForm, type UseFormReturnType } from '@mantine/form';
import { useDisclosure } from '@mantine/hooks';
import { notifications } from '@mantine/notifications';
import { IconPlus, IconEye } from '@tabler/icons-react';
import { apiClient } from '../../../lib/apiClient';
import { DataTableToolbar } from '../../../components/reporting/DataTableToolbar';
import { UserSelect } from '../../../components/forms/UserSelect';
import { useLookupOptions } from '../../../lib/useLookupOptions';

interface CycleRow {
  id: number;
  title: string;
  period_start: string;
  period_end: string;
  lead_auditor: { full_name: string } | null;
  findings_count: number;
}

interface Finding {
  id: number;
  reference: string;
  finding: string;
  severity: { name_en: string };
  status: { name_en: string };
  due_date: string | null;
}

const PAGE_SIZE = 15;

// Small inline helper to keep the audit-finding lookup selects concise.
function SelectFromOptions({ label, options, form, field }: {
  label: string; options: { value: string; label: string }[];
  form: UseFormReturnType<Record<string, unknown>>; field: string;
}) {
  return <Select label={label} data={options} required {...form.getInputProps(field)} />;
}

export default function AuditPage() {
  const [records, setRecords] = useState<CycleRow[]>([]);
  const [total, setTotal] = useState(0);
  const [page, setPage] = useState(1);
  const [search, setSearch] = useState('');
  const [loading, setLoading] = useState(false);
  const [createOpened, { open: openCreate, close: closeCreate }] = useDisclosure(false);
  const [findingsCycleId, setFindingsCycleId] = useState<number | null>(null);
  const [findings, setFindings] = useState<Finding[]>([]);
  const [addFindingOpened, { open: openAddFinding, close: closeAddFinding }] = useDisclosure(false);
  const { options: severityOptions } = useLookupOptions('audit-finding-severities');
  const { options: findingStatusOptions } = useLookupOptions('audit-finding-statuses');

  const form = useForm({
    initialValues: { title: '', period_start: new Date(), period_end: new Date(), scope: '', lead_auditor_user_id: '' },
  });

  const findingForm = useForm({
    initialValues: { reference: '', finding: '', severity_id: '', recommendation: '', responsible_user_id: '', due_date: null as Date | null, status_id: '' },
  });

  const fetchData = useCallback(async () => {
    setLoading(true);
    try {
      const { data } = await apiClient.get('/governance/audit-cycles', { params: { q: search || undefined, page, per_page: PAGE_SIZE } });
      setRecords(data.data);
      setTotal(data.total ?? data.data.length);
    } finally {
      setLoading(false);
    }
  }, [search, page]);

  useEffect(() => { fetchData(); }, [fetchData]);

  const handleCreate = form.onSubmit(async (values) => {
    try {
      await apiClient.post('/governance/audit-cycles', {
        ...values,
        lead_auditor_user_id: values.lead_auditor_user_id ? Number(values.lead_auditor_user_id) : null,
        period_start: values.period_start.toISOString().slice(0, 10),
        period_end: values.period_end.toISOString().slice(0, 10),
      });
      notifications.show({ color: 'green', message: 'Audit cycle created.' });
      closeCreate();
      form.reset();
      fetchData();
    } catch {
      notifications.show({ color: 'red', title: 'Error', message: 'Could not create audit cycle.' });
    }
  });

  const openFindings = async (cycleId: number) => {
    setFindingsCycleId(cycleId);
    const { data } = await apiClient.get(`/governance/audit-cycles/${cycleId}`);
    setFindings(data.findings);
  };

  const handleAddFinding = findingForm.onSubmit(async (values) => {
    if (!findingsCycleId) return;
    await apiClient.post(`/governance/audit-cycles/${findingsCycleId}/findings`, {
      ...values,
      severity_id: Number(values.severity_id),
      status_id: Number(values.status_id),
      responsible_user_id: values.responsible_user_id ? Number(values.responsible_user_id) : null,
      due_date: values.due_date ? values.due_date.toISOString().slice(0, 10) : null,
    });
    notifications.show({ color: 'green', message: 'Finding added.' });
    closeAddFinding();
    findingForm.reset();
    openFindings(findingsCycleId);
    fetchData();
  });

  return (
    <Stack>
      <Group justify="space-between">
        <Title order={2}>Audit Organ</Title>
        <Badge color="kiyovuGreen">{total} audit cycles</Badge>
      </Group>

      <Paper withBorder p="md" radius="md">
        <DataTableToolbar
          searchValue={search}
          onSearchChange={(v) => { setSearch(v); setPage(1); }}
          onAdd={openCreate}
          addLabel="New Audit Cycle"
          onExport={() => notifications.show({ message: 'Export available from Bundle 3 onward for this module.' })}
          onPrint={() => notifications.show({ message: 'Report available from Bundle 3 onward for this module.' })}
          canExport={false}
        />

        <DataTable<CycleRow>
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
            { accessor: 'title', title: 'Title' },
            { accessor: 'period_start', title: 'From' },
            { accessor: 'period_end', title: 'To' },
            { accessor: 'lead_auditor.full_name', title: 'Lead Auditor', render: (r) => r.lead_auditor?.full_name ?? '—' },
            { accessor: 'findings_count', title: 'Findings' },
            {
              accessor: 'actions',
              title: '',
              textAlign: 'right',
              render: (r) => (
                <Tooltip label="View findings">
                  <ActionIcon variant="subtle" onClick={() => openFindings(r.id)}>
                    <IconEye size={16} />
                  </ActionIcon>
                </Tooltip>
              ),
            },
          ]}
        />
      </Paper>

      <Modal opened={createOpened} onClose={closeCreate} title="New Audit Cycle">
        <form onSubmit={handleCreate}>
          <Stack gap="sm">
            <TextInput label="Title" required {...form.getInputProps('title')} />
            <Group grow>
              <DatePickerInput label="Period start" required {...form.getInputProps('period_start')} />
              <DatePickerInput label="Period end" required {...form.getInputProps('period_end')} />
            </Group>
            <Textarea label="Scope" {...form.getInputProps('scope')} />
            <UserSelect label="Lead auditor" value={form.values.lead_auditor_user_id} onChange={(v) => form.setFieldValue('lead_auditor_user_id', v)} />
            <Group justify="flex-end">
              <Button variant="default" onClick={closeCreate}>Cancel</Button>
              <Button type="submit" color="kiyovuGreen">Create</Button>
            </Group>
          </Stack>
        </form>
      </Modal>

      <Modal opened={Boolean(findingsCycleId)} onClose={() => setFindingsCycleId(null)} title="Audit Findings" size="lg">
        <Stack>
          <Group justify="flex-end">
            <Button size="xs" leftSection={<IconPlus size={14} />} color="kiyovuGreen" onClick={openAddFinding}>
              Add Finding
            </Button>
          </Group>
          <Table striped>
            <Table.Thead>
              <Table.Tr><Table.Th>Ref</Table.Th><Table.Th>Finding</Table.Th><Table.Th>Severity</Table.Th><Table.Th>Status</Table.Th></Table.Tr>
            </Table.Thead>
            <Table.Tbody>
              {findings.map((f) => (
                <Table.Tr key={f.id}>
                  <Table.Td>{f.reference}</Table.Td>
                  <Table.Td>{f.finding}</Table.Td>
                  <Table.Td><Badge variant="light">{f.severity.name_en}</Badge></Table.Td>
                  <Table.Td><Badge variant="light" color="kiyovuGreen">{f.status.name_en}</Badge></Table.Td>
                </Table.Tr>
              ))}
              {findings.length === 0 && (
                <Table.Tr><Table.Td colSpan={4}><Text c="dimmed" ta="center">No findings recorded yet.</Text></Table.Td></Table.Tr>
              )}
            </Table.Tbody>
          </Table>
        </Stack>
      </Modal>

      <Modal opened={addFindingOpened} onClose={closeAddFinding} title="Add Finding" size="lg">
        <form onSubmit={handleAddFinding}>
          <Stack gap="sm">
            <TextInput label="Reference" placeholder="AF-2026-001" required {...findingForm.getInputProps('reference')} />
            <Textarea label="Finding" required minRows={2} {...findingForm.getInputProps('finding')} />
            <Group grow>
              <SelectFromOptions label="Severity" options={severityOptions} form={findingForm} field="severity_id" />
              <SelectFromOptions label="Status" options={findingStatusOptions} form={findingForm} field="status_id" />
            </Group>
            <Textarea label="Recommendation" {...findingForm.getInputProps('recommendation')} />
            <UserSelect label="Responsible person" value={findingForm.values.responsible_user_id} onChange={(v) => findingForm.setFieldValue('responsible_user_id', v)} />
            <DatePickerInput label="Due date" {...findingForm.getInputProps('due_date')} />
            <Group justify="flex-end">
              <Button variant="default" onClick={closeAddFinding}>Cancel</Button>
              <Button type="submit" color="kiyovuGreen">Save</Button>
            </Group>
          </Stack>
        </form>
      </Modal>
    </Stack>
  );
}
