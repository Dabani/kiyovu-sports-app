import { useEffect, useState, useCallback } from 'react';
import { Title, Badge, Group, Paper, Stack, Modal, Button, Textarea, ActionIcon, Tooltip } from '@mantine/core';
import { DatePickerInput } from '@mantine/dates';
import { DataTable } from 'mantine-datatable';
import { useForm } from '@mantine/form';
import { useDisclosure } from '@mantine/hooks';
import { notifications } from '@mantine/notifications';
import { IconPlus, IconBan } from '@tabler/icons-react';
import { apiClient } from '../../../lib/apiClient';
import { DataTableToolbar } from '../../../components/reporting/DataTableToolbar';
import { RichTextField } from '../../../components/forms/RichTextField';
import { UserSelect } from '../../../components/forms/UserSelect';

interface HonoraryRow {
  id: number;
  user: { id: number; full_name: string };
  citation: string;
  conferred_at: string;
  status: { code: string; name_en: string };
}

const PAGE_SIZE = 15;

export default function HonoraryMembershipPage() {
  const [records, setRecords] = useState<HonoraryRow[]>([]);
  const [total, setTotal] = useState(0);
  const [page, setPage] = useState(1);
  const [search, setSearch] = useState('');
  const [loading, setLoading] = useState(false);
  const [opened, { open, close }] = useDisclosure(false);
  const [revokeTarget, setRevokeTarget] = useState<HonoraryRow | null>(null);
  const [revokeReason, setRevokeReason] = useState('');

  const form = useForm({ initialValues: { user_id: '', citation: '', conferred_at: new Date() } });

  const fetchData = useCallback(async () => {
    setLoading(true);
    try {
      const { data } = await apiClient.get('/governance/honorary-memberships', { params: { q: search || undefined, page, per_page: PAGE_SIZE } });
      setRecords(data.data);
      setTotal(data.total ?? data.data.length);
    } finally {
      setLoading(false);
    }
  }, [search, page]);

  useEffect(() => { fetchData(); }, [fetchData]);

  const handleSubmit = form.onSubmit(async (values) => {
    try {
      await apiClient.post('/governance/honorary-memberships', {
        ...values,
        user_id: Number(values.user_id),
        conferred_at: values.conferred_at.toISOString().slice(0, 10),
      });
      notifications.show({ color: 'green', message: 'Honorary membership conferred.' });
      close();
      form.reset();
      fetchData();
    } catch {
      notifications.show({ color: 'red', title: 'Error', message: 'Could not confer honorary membership.' });
    }
  });

  const submitRevoke = async () => {
    if (!revokeTarget) return;
    await apiClient.post(`/governance/honorary-memberships/${revokeTarget.id}/revoke`, { revocation_reason: revokeReason });
    notifications.show({ color: 'green', message: 'Honorary membership revoked.' });
    setRevokeTarget(null);
    fetchData();
  };

  return (
    <Stack>
      <Group justify="space-between">
        <Title order={2}>Honorary Membership & Honorary College</Title>
        <Badge color="kiyovuGreen">{total} total</Badge>
      </Group>

      <Paper withBorder p="md" radius="md">
        <DataTableToolbar
          searchValue={search}
          onSearchChange={(v) => { setSearch(v); setPage(1); }}
          onAdd={open}
          addLabel="Confer Honorary Membership"
          onExport={() => notifications.show({ message: 'Export not yet wired for this module preview.' })}
          onPrint={() => notifications.show({ message: 'Report not yet wired for this module preview.' })}
          canExport={false}
        />

        <DataTable<HonoraryRow>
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
            { accessor: 'user.full_name', title: 'Name' },
            { accessor: 'citation', title: 'Citation', render: (r) => r.citation.length > 60 ? `${r.citation.slice(0, 60)}…` : r.citation },
            { accessor: 'conferred_at', title: 'Conferred' },
            {
              accessor: 'status',
              title: 'Status',
              render: (r) => <Badge color={r.status.code === 'active' ? 'green' : 'gray'} variant="light">{r.status.name_en}</Badge>,
            },
            {
              accessor: 'actions',
              title: '',
              textAlign: 'right',
              render: (r) => r.status.code === 'active' ? (
                <Tooltip label="Revoke">
                  <ActionIcon variant="subtle" color="red" onClick={() => setRevokeTarget(r)}>
                    <IconBan size={16} />
                  </ActionIcon>
                </Tooltip>
              ) : null,
            },
          ]}
        />
      </Paper>

      <Modal opened={opened} onClose={close} title="Confer Honorary Membership">
        <form onSubmit={handleSubmit}>
          <Stack gap="sm">
            <UserSelect label="Member" value={form.values.user_id} onChange={(v) => form.setFieldValue('user_id', v)} required />
            <DatePickerInput label="Conferred date" required {...form.getInputProps('conferred_at')} />
            <RichTextField label="Citation" value={form.values.citation} onChange={(html) => form.setFieldValue('citation', html)} />
            <Group justify="flex-end">
              <Button variant="default" onClick={close}>Cancel</Button>
              <Button type="submit" color="kiyovuGreen" leftSection={<IconPlus size={16} />}>Confer</Button>
            </Group>
          </Stack>
        </form>
      </Modal>

      <Modal opened={Boolean(revokeTarget)} onClose={() => setRevokeTarget(null)} title="Revoke honorary membership">
        <Stack gap="sm">
          <Textarea label="Reason" required value={revokeReason} onChange={(e) => setRevokeReason(e.currentTarget.value)} />
          <Group justify="flex-end">
            <Button variant="default" onClick={() => setRevokeTarget(null)}>Cancel</Button>
            <Button color="red" onClick={submitRevoke}>Revoke</Button>
          </Group>
        </Stack>
      </Modal>
    </Stack>
  );
}
