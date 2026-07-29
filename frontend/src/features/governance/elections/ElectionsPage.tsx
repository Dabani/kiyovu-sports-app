import { useEffect, useState, useCallback } from 'react';
import {
  Title, Badge, Group, Paper, Stack, Modal, Button, TextInput, Select, Table, Text, NumberInput, ActionIcon, Tooltip,
} from '@mantine/core';
import { DatePickerInput } from '@mantine/dates';
import { DataTable } from 'mantine-datatable';
import { useForm } from '@mantine/form';
import { useDisclosure } from '@mantine/hooks';
import { notifications } from '@mantine/notifications';
import { IconPlus, IconEye, IconCertificate } from '@tabler/icons-react';
import { apiClient } from '../../../lib/apiClient';
import { DataTableToolbar } from '../../../components/reporting/DataTableToolbar';
import { UserSelect } from '../../../components/forms/UserSelect';
import { useLookupOptions } from '../../../lib/useLookupOptions';

interface CycleRow {
  id: number;
  title: string;
  position: { title_en: string };
  status: { code: string; name_en: string };
  voting_at: string;
  candidates_count: number;
}

interface Candidate {
  id: number;
  user: { full_name: string };
  status: { name_en: string };
  result: { votes_received: number; is_winner: boolean } | null;
}

const PAGE_SIZE = 15;

export default function ElectionsPage() {
  const [records, setRecords] = useState<CycleRow[]>([]);
  const [total, setTotal] = useState(0);
  const [page, setPage] = useState(1);
  const [loading, setLoading] = useState(false);
  const [createOpened, { open: openCreate, close: closeCreate }] = useDisclosure(false);
  const [detailCycle, setDetailCycle] = useState<{ id: number; title: string; candidates: Candidate[] } | null>(null);
  const [nominateOpened, { open: openNominate, close: closeNominate }] = useDisclosure(false);
  const [voteInputs, setVoteInputs] = useState<Record<number, number>>({});
  const { options: positionOptions } = useLookupOptions('organizational-positions');
  const { options: cycleStatusOptions } = useLookupOptions('election-cycle-statuses');

  const form = useForm({
    initialValues: {
      organizational_position_id: '', title: '', nomination_opens_at: new Date(),
      nomination_closes_at: new Date(), voting_at: new Date(), status_id: '',
    },
  });
  const nominateForm = useForm({ initialValues: { user_id: '', manifesto: '' } });

  const fetchData = useCallback(async () => {
    setLoading(true);
    try {
      const { data } = await apiClient.get('/governance/election-cycles', { params: { page, per_page: PAGE_SIZE } });
      setRecords(data.data);
      setTotal(data.total ?? data.data.length);
    } finally {
      setLoading(false);
    }
  }, [page]);

  useEffect(() => { fetchData(); }, [fetchData]);

  const handleCreate = form.onSubmit(async (values) => {
    try {
      await apiClient.post('/governance/election-cycles', {
        ...values,
        organizational_position_id: Number(values.organizational_position_id),
        status_id: Number(values.status_id),
        nomination_opens_at: values.nomination_opens_at.toISOString().slice(0, 10),
        nomination_closes_at: values.nomination_closes_at.toISOString().slice(0, 10),
        voting_at: values.voting_at.toISOString().slice(0, 10),
      });
      notifications.show({ color: 'green', message: 'Election cycle announced.' });
      closeCreate();
      form.reset();
      fetchData();
    } catch {
      notifications.show({ color: 'red', title: 'Error', message: 'Could not announce election.' });
    }
  });

  const openDetail = async (cycle: CycleRow) => {
    const { data } = await apiClient.get(`/governance/election-cycles/${cycle.id}`);
    setDetailCycle({ id: cycle.id, title: cycle.title, candidates: data.candidates });
    setVoteInputs({});
  };

  const submitNomination = nominateForm.onSubmit(async (values) => {
    if (!detailCycle) return;
    await apiClient.post(`/governance/election-cycles/${detailCycle.id}/nominate`, { ...values, user_id: Number(values.user_id) });
    notifications.show({ color: 'green', message: 'Candidate nominated.' });
    closeNominate();
    nominateForm.reset();
    openDetail({ id: detailCycle.id, title: detailCycle.title } as CycleRow);
  });

  const certifyResults = async () => {
    if (!detailCycle) return;
    const results = detailCycle.candidates.map((c) => ({
      election_candidate_id: c.id,
      votes_received: voteInputs[c.id] ?? 0,
    }));
    await apiClient.post(`/governance/election-cycles/${detailCycle.id}/certify-results`, { results });
    notifications.show({ color: 'green', message: 'Results certified. Winner notified.' });
    openDetail({ id: detailCycle.id, title: detailCycle.title } as CycleRow);
    fetchData();
  };

  return (
    <Stack>
      <Group justify="space-between">
        <Title order={2}>Electoral Commission</Title>
        <Badge color="kiyovuGreen">{total} election cycles</Badge>
      </Group>

      <Paper withBorder p="md" radius="md">
        <DataTableToolbar
          searchValue=""
          onSearchChange={() => undefined}
          onAdd={openCreate}
          addLabel="Announce Election"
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
            { accessor: 'position.title_en', title: 'Position' },
            { accessor: 'voting_at', title: 'Voting Date' },
            { accessor: 'candidates_count', title: 'Candidates' },
            { accessor: 'status.name_en', title: 'Status', render: (r) => <Badge variant="light" color="kiyovuGreen">{r.status.name_en}</Badge> },
            {
              accessor: 'actions', title: '', textAlign: 'right',
              render: (r) => (
                <Tooltip label="Candidates & results">
                  <ActionIcon variant="subtle" onClick={() => openDetail(r)}>
                    <IconEye size={16} />
                  </ActionIcon>
                </Tooltip>
              ),
            },
          ]}
        />
      </Paper>

      <Modal opened={createOpened} onClose={closeCreate} title="Announce Election Cycle" size="lg">
        <form onSubmit={handleCreate}>
          <Stack gap="sm">
            <Select label="Position" data={positionOptions} searchable required {...form.getInputProps('organizational_position_id')} />
            <TextInput label="Title" required placeholder="e.g. 2026 Executive Organ Elections — President" {...form.getInputProps('title')} />
            <Group grow>
              <DatePickerInput label="Nomination opens" required {...form.getInputProps('nomination_opens_at')} />
              <DatePickerInput label="Nomination closes" required {...form.getInputProps('nomination_closes_at')} />
            </Group>
            <DatePickerInput label="Voting date" required {...form.getInputProps('voting_at')} />
            <Select label="Status" data={cycleStatusOptions} required {...form.getInputProps('status_id')} />
            <Group justify="flex-end">
              <Button variant="default" onClick={closeCreate}>Cancel</Button>
              <Button type="submit" color="kiyovuGreen">Announce</Button>
            </Group>
          </Stack>
        </form>
      </Modal>

      <Modal opened={Boolean(detailCycle)} onClose={() => setDetailCycle(null)} title={detailCycle?.title} size="lg">
        <Stack>
          <Group justify="flex-end">
            <Button size="xs" leftSection={<IconPlus size={14} />} variant="light" color="kiyovuGreen" onClick={openNominate}>
              Nominate Candidate
            </Button>
            <Button size="xs" leftSection={<IconCertificate size={14} />} color="kiyovuGreen" onClick={certifyResults}>
              Certify Results
            </Button>
          </Group>
          <Table striped>
            <Table.Thead>
              <Table.Tr><Table.Th>Candidate</Table.Th><Table.Th>Status</Table.Th><Table.Th>Votes</Table.Th></Table.Tr>
            </Table.Thead>
            <Table.Tbody>
              {detailCycle?.candidates.map((c) => (
                <Table.Tr key={c.id}>
                  <Table.Td>{c.user.full_name}</Table.Td>
                  <Table.Td>
                    <Badge variant="light" color={c.result?.is_winner ? 'green' : 'gray'}>{c.status.name_en}</Badge>
                  </Table.Td>
                  <Table.Td>
                    <NumberInput
                      w={100}
                      min={0}
                      defaultValue={c.result?.votes_received ?? 0}
                      onChange={(v) => setVoteInputs((prev) => ({ ...prev, [c.id]: Number(v) || 0 }))}
                    />
                  </Table.Td>
                </Table.Tr>
              ))}
              {!detailCycle?.candidates.length && (
                <Table.Tr><Table.Td colSpan={3}><Text c="dimmed" ta="center">No candidates nominated yet.</Text></Table.Td></Table.Tr>
              )}
            </Table.Tbody>
          </Table>
        </Stack>
      </Modal>

      <Modal opened={nominateOpened} onClose={closeNominate} title="Nominate Candidate">
        <form onSubmit={submitNomination}>
          <Stack gap="sm">
            <UserSelect label="Candidate" value={nominateForm.values.user_id} onChange={(v) => nominateForm.setFieldValue('user_id', v)} required />
            <Group justify="flex-end">
              <Button variant="default" onClick={closeNominate}>Cancel</Button>
              <Button type="submit" color="kiyovuGreen">Nominate</Button>
            </Group>
          </Stack>
        </form>
      </Modal>
    </Stack>
  );
}
