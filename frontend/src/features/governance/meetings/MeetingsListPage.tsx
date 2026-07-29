import { useEffect, useState, useCallback } from 'react';
import { Title, Badge, Group, Paper, Stack, Modal, TextInput, Select, Button, ActionIcon, Tooltip } from '@mantine/core';
import { DateTimePicker } from '@mantine/dates';
import { DataTable } from 'mantine-datatable';
import { useForm } from '@mantine/form';
import { useDisclosure } from '@mantine/hooks';
import { useNavigate } from 'react-router-dom';
import { notifications } from '@mantine/notifications';
import { IconPlus, IconEye } from '@tabler/icons-react';
import { DataTableToolbar } from '../../../components/reporting/DataTableToolbar';
import { RichTextField } from '../../../components/forms/RichTextField';
import { downloadFile, previewPdf, type PeriodParams } from '../../../lib/reporting';
import { useLookupOptions } from '../../../lib/useLookupOptions';
import { meetingsApi } from './meetingsApi';

interface MeetingRow {
  id: number;
  title: string;
  unit: { id: number; name_en: string };
  type: { name_en: string };
  status: { code: string; name_en: string };
  scheduled_at: string;
  quorum_met: boolean | null;
}

interface Props {
  /** Fixed organ name (e.g. "General Assembly", "Board of Directors",
   *  "Executive Organ") — locks the page to that organ's meetings and
   *  hides the unit selector. Omit for the Commissions page, which shows
   *  a unit selector across all commissions. */
  unitName?: string;
  pageTitle: string;
}

const PAGE_SIZE = 15;

export default function MeetingsListPage({ unitName, pageTitle }: Props) {
  const navigate = useNavigate();
  const { options: unitOptions } = useLookupOptions('organizational-units');
  const { options: typeOptions } = useLookupOptions('meeting-types');
  const [records, setRecords] = useState<MeetingRow[]>([]);
  const [total, setTotal] = useState(0);
  const [page, setPage] = useState(1);
  const [search, setSearch] = useState('');
  const [loading, setLoading] = useState(false);
  const [opened, { open, close }] = useDisclosure(false);

  const lockedUnitId = unitName ? unitOptions.find((u) => u.label === unitName)?.value : undefined;

  const form = useForm({
    initialValues: {
      organizational_unit_id: '',
      meeting_type_id: '',
      title: '',
      scheduled_at: new Date(),
      location: '',
      agenda: '',
    },
  });

  const fetchData = useCallback(async () => {
    if (unitName && !lockedUnitId) return; // wait for unit lookup to resolve
    setLoading(true);
    try {
      const { data } = await meetingsApi.list({
        q: search || undefined,
        page,
        per_page: PAGE_SIZE,
        'filter[organizational_unit_id]': lockedUnitId,
      });
      setRecords(data.data);
      setTotal(data.total ?? data.data.length);
    } finally {
      setLoading(false);
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [search, page, lockedUnitId]);

  useEffect(() => { fetchData(); }, [fetchData]);

  const openCreate = () => {
    form.reset();
    if (lockedUnitId) form.setFieldValue('organizational_unit_id', lockedUnitId);
    open();
  };

  const handleSubmit = form.onSubmit(async (values) => {
    try {
      await meetingsApi.create({
        ...values,
        organizational_unit_id: Number(values.organizational_unit_id),
        meeting_type_id: Number(values.meeting_type_id),
        scheduled_at: values.scheduled_at.toISOString(),
      });
      notifications.show({ color: 'green', message: 'Meeting scheduled.' });
      close();
      fetchData();
    } catch {
      notifications.show({ color: 'red', title: 'Error', message: 'Could not schedule meeting.' });
    }
  });

  return (
    <Stack>
      <Group justify="space-between">
        <Title order={2}>{pageTitle}</Title>
        <Badge color="kiyovuGreen">{total} meetings</Badge>
      </Group>

      <Paper withBorder p="md" radius="md">
        <DataTableToolbar
          searchValue={search}
          onSearchChange={(v) => { setSearch(v); setPage(1); }}
          onAdd={openCreate}
          addLabel="Schedule Meeting"
          onExport={() => downloadFile('/governance/meetings/export', { q: search || undefined, 'filter[organizational_unit_id]': lockedUnitId }, 'meetings.xlsx')}
          onPrint={(period: PeriodParams) => previewPdf('/governance/meetings/report', { q: search || undefined, 'filter[organizational_unit_id]': lockedUnitId, ...period })}
        />

        <DataTable<MeetingRow>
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
            ...(unitName ? [] : [{ accessor: 'unit.name_en', title: 'Organ/Commission' }]),
            { accessor: 'title', title: 'Title' },
            { accessor: 'type.name_en', title: 'Type' },
            { accessor: 'scheduled_at', title: 'Scheduled', render: (r: MeetingRow) => new Date(r.scheduled_at).toLocaleString() },
            {
              accessor: 'status',
              title: 'Status',
              render: (r: MeetingRow) => <Badge variant="light" color="kiyovuGreen">{r.status.name_en}</Badge>,
            },
            {
              accessor: 'actions',
              title: '',
              textAlign: 'right',
              render: (r: MeetingRow) => (
                <Tooltip label="Open — attendance, minutes, resolutions">
                  <ActionIcon variant="subtle" onClick={() => navigate(`/governance/meetings/${r.id}`)}>
                    <IconEye size={16} />
                  </ActionIcon>
                </Tooltip>
              ),
            },
          ]}
        />
      </Paper>

      <Modal opened={opened} onClose={close} title="Schedule Meeting" size="lg">
        <form onSubmit={handleSubmit}>
          <Stack gap="sm">
            {!unitName && (
              <Select label="Organ / Commission" data={unitOptions} searchable required {...form.getInputProps('organizational_unit_id')} />
            )}
            <Select label="Meeting Type" data={typeOptions} required {...form.getInputProps('meeting_type_id')} />
            <TextInput label="Title" required {...form.getInputProps('title')} />
            <DateTimePicker label="Scheduled at" required {...form.getInputProps('scheduled_at')} />
            <TextInput label="Location" {...form.getInputProps('location')} />
            <RichTextField
              label="Agenda"
              value={form.values.agenda}
              onChange={(html) => form.setFieldValue('agenda', html)}
            />
            <Group justify="flex-end">
              <Button variant="default" onClick={close}>Cancel</Button>
              <Button type="submit" color="kiyovuGreen" leftSection={<IconPlus size={16} />}>Schedule</Button>
            </Group>
          </Stack>
        </form>
      </Modal>
    </Stack>
  );
}
