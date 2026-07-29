import { useEffect, useState, useCallback } from 'react';
import { Title, Badge, Group, Paper, Stack, Modal, Button, TextInput, Textarea, Select } from '@mantine/core';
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
  case_reference: string;
  title: string;
  type: { name_en: string };
  status: { code: string; name_en: string };
  opened_at: string;
}

const PAGE_SIZE = 15;

export default function LegalCasesPage() {
  const [records, setRecords] = useState<CaseRow[]>([]);
  const [total, setTotal] = useState(0);
  const [page, setPage] = useState(1);
  const [search, setSearch] = useState('');
  const [loading, setLoading] = useState(false);
  const [opened, { open, close }] = useDisclosure(false);
  const { options: typeOptions } = useLookupOptions('legal-case-types');
  const { options: statusOptions } = useLookupOptions('legal-case-statuses');

  const form = useForm({
    initialValues: { case_type_id: '', title: '', description: '', assigned_to_user_id: '', external_counsel: '', status_id: '' },
  });

  const fetchData = useCallback(async () => {
    setLoading(true);
    try {
      const { data } = await apiClient.get('/governance/legal-cases', { params: { q: search || undefined, page, per_page: PAGE_SIZE } });
      setRecords(data.data);
      setTotal(data.total ?? data.data.length);
    } finally {
      setLoading(false);
    }
  }, [search, page]);

  useEffect(() => { fetchData(); }, [fetchData]);

  const handleSubmit = form.onSubmit(async (values) => {
    try {
      await apiClient.post('/governance/legal-cases', {
        ...values,
        case_type_id: Number(values.case_type_id),
        status_id: Number(values.status_id),
        assigned_to_user_id: values.assigned_to_user_id ? Number(values.assigned_to_user_id) : null,
      });
      notifications.show({ color: 'green', message: 'Legal case opened.' });
      close();
      form.reset();
      fetchData();
    } catch {
      notifications.show({ color: 'red', title: 'Error', message: 'Could not open case.' });
    }
  });

  return (
    <Stack>
      <Group justify="space-between">
        <Title order={2}>Legal Commission</Title>
        <Badge color="kiyovuGreen">{total} cases</Badge>
      </Group>

      <Paper withBorder p="md" radius="md">
        <DataTableToolbar
          searchValue={search}
          onSearchChange={(v) => { setSearch(v); setPage(1); }}
          onAdd={open}
          addLabel="Open Case"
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
            { accessor: 'case_reference', title: 'Ref' },
            { accessor: 'title', title: 'Title' },
            { accessor: 'type.name_en', title: 'Type' },
            { accessor: 'opened_at', title: 'Opened' },
            {
              accessor: 'status',
              title: 'Status',
              render: (r) => <Badge variant="light" color={r.status.code === 'closed' ? 'gray' : 'yellow'}>{r.status.name_en}</Badge>,
            },
          ]}
        />
      </Paper>

      <Modal opened={opened} onClose={close} title="Open Legal Case" size="lg">
        <form onSubmit={handleSubmit}>
          <Stack gap="sm">
            <Select label="Case type" data={typeOptions} required {...form.getInputProps('case_type_id')} />
            <TextInput label="Title" required {...form.getInputProps('title')} />
            <Textarea label="Description" required minRows={3} {...form.getInputProps('description')} />
            <UserSelect label="Assigned to" value={form.values.assigned_to_user_id} onChange={(v) => form.setFieldValue('assigned_to_user_id', v)} />
            <TextInput label="External counsel (optional)" {...form.getInputProps('external_counsel')} />
            <Select label="Status" data={statusOptions} required {...form.getInputProps('status_id')} />
            <Group justify="flex-end">
              <Button variant="default" onClick={close}>Cancel</Button>
              <Button type="submit" color="kiyovuGreen">Open Case</Button>
            </Group>
          </Stack>
        </form>
      </Modal>
    </Stack>
  );
}
