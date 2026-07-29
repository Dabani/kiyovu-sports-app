import { useEffect, useState, useCallback } from 'react';
import { Title, Badge, Group, Paper, Stack, Modal, Button, Textarea, Select } from '@mantine/core';
import { DataTable } from 'mantine-datatable';
import { useForm } from '@mantine/form';
import { useDisclosure } from '@mantine/hooks';
import { notifications } from '@mantine/notifications';
import { apiClient } from '../../../lib/apiClient';
import { DataTableToolbar } from '../../../components/reporting/DataTableToolbar';
import { UserSelect } from '../../../components/forms/UserSelect';
import { useLookupOptions } from '../../../lib/useLookupOptions';

interface CaseRow {
  id: number;
  case_number: string;
  dispute_type: { name_en: string };
  complainant: { full_name: string };
  status: { code: string; name_en: string };
  filed_at: string;
}

const PAGE_SIZE = 15;

export default function CroCasesPage() {
  const [records, setRecords] = useState<CaseRow[]>([]);
  const [total, setTotal] = useState(0);
  const [page, setPage] = useState(1);
  const [search, setSearch] = useState('');
  const [loading, setLoading] = useState(false);
  const [createOpened, { open: openCreate, close: closeCreate }] = useDisclosure(false);
  const [decideTarget, setDecideTarget] = useState<CaseRow | null>(null);
  const { options: disputeTypeOptions } = useLookupOptions('cro-dispute-types');
  const { options: caseStatusOptions } = useLookupOptions('cro-case-statuses');

  const form = useForm({ initialValues: { dispute_type_id: '', complainant_user_id: '', respondent_user_id: '', summary: '' } });
  const decisionForm = useForm({ initialValues: { decision: '', status_id: '' } });

  const fetchData = useCallback(async () => {
    setLoading(true);
    try {
      const { data } = await apiClient.get('/governance/cro-cases', { params: { q: search || undefined, page, per_page: PAGE_SIZE } });
      setRecords(data.data);
      setTotal(data.total ?? data.data.length);
    } finally {
      setLoading(false);
    }
  }, [search, page]);

  useEffect(() => { fetchData(); }, [fetchData]);

  const handleCreate = form.onSubmit(async (values) => {
    try {
      await apiClient.post('/governance/cro-cases', {
        ...values,
        complainant_user_id: Number(values.complainant_user_id),
        respondent_user_id: values.respondent_user_id ? Number(values.respondent_user_id) : null,
        dispute_type_id: Number(values.dispute_type_id),
      });
      notifications.show({ color: 'green', message: 'Case filed.' });
      closeCreate();
      form.reset();
      fetchData();
    } catch {
      notifications.show({ color: 'red', title: 'Error', message: 'Could not file case.' });
    }
  });

  const submitDecision = decisionForm.onSubmit(async (values) => {
    if (!decideTarget) return;
    await apiClient.put(`/governance/cro-cases/${decideTarget.id}`, {
      ...values,
      status_id: Number(values.status_id),
      decided_at: new Date().toISOString().slice(0, 10),
    });
    notifications.show({ color: 'green', message: 'Decision recorded. Complainant notified.' });
    setDecideTarget(null);
    decisionForm.reset();
    fetchData();
  });

  return (
    <Stack>
      <Group justify="space-between">
        <Title order={2}>Conflict Resolution Organ</Title>
        <Badge color="kiyovuGreen">{total} cases</Badge>
      </Group>

      <Paper withBorder p="md" radius="md">
        <DataTableToolbar
          searchValue={search}
          onSearchChange={(v) => { setSearch(v); setPage(1); }}
          onAdd={openCreate}
          addLabel="File Case"
          onExport={() => notifications.show({ message: 'Export available from Bundle 3 onward for this module.' })}
          onPrint={() => notifications.show({ message: 'Report available from Bundle 3 onward for this module.' })}
          canExport={false}
        />

        <DataTable<CaseRow>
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
            { accessor: 'case_number', title: 'Case #' },
            { accessor: 'dispute_type.name_en', title: 'Type' },
            { accessor: 'complainant.full_name', title: 'Complainant' },
            { accessor: 'filed_at', title: 'Filed' },
            {
              accessor: 'status',
              title: 'Status',
              render: (r) => <Badge variant="light" color={r.status.code === 'resolved' || r.status.code === 'closed' ? 'green' : 'yellow'}>{r.status.name_en}</Badge>,
            },
          ]}
          onRowClick={({ record }) => setDecideTarget(record)}
        />
      </Paper>

      <Modal opened={createOpened} onClose={closeCreate} title="File Case" size="lg">
        <form onSubmit={handleCreate}>
          <Stack gap="sm">
            <Select label="Dispute type" data={disputeTypeOptions} required {...form.getInputProps('dispute_type_id')} />
            <UserSelect label="Complainant" value={form.values.complainant_user_id} onChange={(v) => form.setFieldValue('complainant_user_id', v)} required />
            <UserSelect label="Respondent (optional)" value={form.values.respondent_user_id} onChange={(v) => form.setFieldValue('respondent_user_id', v)} />
            <Textarea label="Summary" required minRows={3} {...form.getInputProps('summary')} />
            <Group justify="flex-end">
              <Button variant="default" onClick={closeCreate}>Cancel</Button>
              <Button type="submit" color="kiyovuGreen">File</Button>
            </Group>
          </Stack>
        </form>
      </Modal>

      <Modal opened={Boolean(decideTarget)} onClose={() => setDecideTarget(null)} title={`Case ${decideTarget?.case_number ?? ''}`} size="lg">
        <form onSubmit={submitDecision}>
          <Stack gap="sm">
            <Textarea label="Decision" minRows={3} {...decisionForm.getInputProps('decision')} />
            <Select label="Status" data={caseStatusOptions} required {...decisionForm.getInputProps('status_id')} />
            <Group justify="flex-end">
              <Button variant="default" onClick={() => setDecideTarget(null)}>Cancel</Button>
              <Button type="submit" color="kiyovuGreen">Save</Button>
            </Group>
          </Stack>
        </form>
      </Modal>
    </Stack>
  );
}
