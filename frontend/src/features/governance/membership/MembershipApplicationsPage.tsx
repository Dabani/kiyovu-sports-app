import { useEffect, useState, useCallback } from 'react';
import { Title, Badge, Group, ActionIcon, Tooltip, Paper, Stack, Modal, Textarea, Button } from '@mantine/core';
import { DataTable } from 'mantine-datatable';
import { IconCheck, IconX } from '@tabler/icons-react';
import { useDisclosure } from '@mantine/hooks';
import { notifications } from '@mantine/notifications';
import { DataTableToolbar } from '../../../components/reporting/DataTableToolbar';
import { downloadFile, previewPdf, type PeriodParams } from '../../../lib/reporting';
import { membershipApi } from './membershipApi';

interface ApplicationRow {
  id: number;
  user: { full_name: string; phone: string };
  category: { name_en: string };
  status: { code: string; name_en: string };
  submitted_at: string;
}

const PAGE_SIZE = 15;

export default function MembershipApplicationsPage() {
  const [records, setRecords] = useState<ApplicationRow[]>([]);
  const [total, setTotal] = useState(0);
  const [page, setPage] = useState(1);
  const [search, setSearch] = useState('');
  const [loading, setLoading] = useState(false);
  const [opened, { open, close }] = useDisclosure(false);
  const [actioning, setActioning] = useState<{ id: number; type: 'approve' | 'reject' } | null>(null);
  const [notes, setNotes] = useState('');

  const fetchData = useCallback(async () => {
    setLoading(true);
    try {
      const { data } = await membershipApi.listApplications({ q: search || undefined, page, per_page: PAGE_SIZE });
      setRecords(data.data);
      setTotal(data.total ?? data.data.length);
    } finally {
      setLoading(false);
    }
  }, [search, page]);

  useEffect(() => { fetchData(); }, [fetchData]);

  const openAction = (id: number, type: 'approve' | 'reject') => {
    setActioning({ id, type });
    setNotes('');
    open();
  };

  const submitAction = async () => {
    if (!actioning) return;
    try {
      if (actioning.type === 'approve') {
        await membershipApi.approveApplication(actioning.id, notes || undefined);
        notifications.show({ color: 'green', message: 'Application approved. Applicant notified.' });
      } else {
        if (!notes) {
          notifications.show({ color: 'red', message: 'A reason is required to reject an application.' });
          return;
        }
        await membershipApi.rejectApplication(actioning.id, notes);
        notifications.show({ color: 'green', message: 'Application rejected. Applicant notified.' });
      }
      close();
      fetchData();
    } catch {
      notifications.show({ color: 'red', title: 'Error', message: 'Action failed.' });
    }
  };

  return (
    <Stack>
      <Group justify="space-between">
        <Title order={2}>Membership Applications</Title>
        <Badge color="kiyovuGreen">{total} total</Badge>
      </Group>

      <Paper withBorder p="md" radius="md">
        <DataTableToolbar
          searchValue={search}
          onSearchChange={(v) => { setSearch(v); setPage(1); }}
          canCreate={false}
          onExport={() => downloadFile('/governance/membership-applications/export', { q: search || undefined }, 'membership-applications.xlsx')}
          onPrint={(period: PeriodParams) => previewPdf('/governance/membership-applications/report', { q: search || undefined, ...period })}
        />

        <DataTable<ApplicationRow>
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
            { accessor: 'user.full_name', title: 'Applicant' },
            { accessor: 'user.phone', title: 'Phone' },
            { accessor: 'category.name_en', title: 'Category' },
            { accessor: 'submitted_at', title: 'Submitted' },
            {
              accessor: 'status',
              title: 'Status',
              render: (r) => (
                <Badge color={r.status.code === 'active' ? 'green' : r.status.code === 'rejected' ? 'red' : 'yellow'} variant="light">
                  {r.status.name_en}
                </Badge>
              ),
            },
            {
              accessor: 'actions',
              title: '',
              textAlign: 'right',
              render: (r) => r.status.code === 'pending' ? (
                <Group gap={4} justify="flex-end">
                  <Tooltip label="Approve">
                    <ActionIcon variant="subtle" color="green" onClick={() => openAction(r.id, 'approve')}>
                      <IconCheck size={16} />
                    </ActionIcon>
                  </Tooltip>
                  <Tooltip label="Reject">
                    <ActionIcon variant="subtle" color="red" onClick={() => openAction(r.id, 'reject')}>
                      <IconX size={16} />
                    </ActionIcon>
                  </Tooltip>
                </Group>
              ) : null,
            },
          ]}
        />
      </Paper>

      <Modal opened={opened} onClose={close} title={actioning?.type === 'approve' ? 'Approve application' : 'Reject application'}>
        <Stack gap="sm">
          <Textarea
            label={actioning?.type === 'approve' ? 'Notes (optional)' : 'Reason (required)'}
            minRows={3}
            value={notes}
            onChange={(e) => setNotes(e.currentTarget.value)}
          />
          <Group justify="flex-end">
            <Button variant="default" onClick={close}>Cancel</Button>
            <Button color={actioning?.type === 'approve' ? 'kiyovuGreen' : 'red'} onClick={submitAction}>
              Confirm
            </Button>
          </Group>
        </Stack>
      </Modal>
    </Stack>
  );
}
