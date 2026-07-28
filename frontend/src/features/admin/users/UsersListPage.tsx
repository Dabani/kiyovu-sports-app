import { useEffect, useState, useCallback } from 'react';
import { Title, Badge, Group, ActionIcon, Tooltip, Paper, Stack } from '@mantine/core';
import { DataTable, type DataTableSortStatus } from 'mantine-datatable';
import { IconEdit, IconTrash, IconUserCog } from '@tabler/icons-react';
import { modals } from '@mantine/modals';
import { notifications } from '@mantine/notifications';
import { useNavigate } from 'react-router-dom';
import { DataTableToolbar } from '../../../components/reporting/DataTableToolbar';
import { downloadFile, previewPdf, type PeriodParams } from '../../../lib/reporting';
import { usersApi, type KiyovuUser } from './usersApi';

const PAGE_SIZE = 15;

export default function UsersListPage() {
  const navigate = useNavigate();
  const [records, setRecords] = useState<KiyovuUser[]>([]);
  const [total, setTotal] = useState(0);
  const [page, setPage] = useState(1);
  const [search, setSearch] = useState('');
  const [loading, setLoading] = useState(false);
  const [sortStatus, setSortStatus] = useState<DataTableSortStatus<KiyovuUser>>({
    columnAccessor: 'created_at',
    direction: 'desc',
  });

  const fetchUsers = useCallback(async () => {
    setLoading(true);
    try {
      const { data } = await usersApi.list({
        q: search || undefined,
        page,
        per_page: PAGE_SIZE,
        sort: sortStatus.columnAccessor,
        direction: sortStatus.direction,
      });
      setRecords(data.data);
      setTotal(data.meta?.total ?? data.data.length);
    } catch {
      notifications.show({ color: 'red', title: 'Error', message: 'Could not load users.' });
    } finally {
      setLoading(false);
    }
  }, [search, page, sortStatus]);

  useEffect(() => {
    fetchUsers();
  }, [fetchUsers]);

  const handleDelete = (user: KiyovuUser) => {
    modals.openConfirmModal({
      title: 'Deactivate user',
      children: `Deactivate ${user.full_name}? This can be reversed by an administrator.`,
      labels: { confirm: 'Deactivate', cancel: 'Cancel' },
      confirmProps: { color: 'red' },
      onConfirm: async () => {
        await usersApi.remove(user.id);
        notifications.show({ color: 'green', message: 'User deactivated.' });
        fetchUsers();
      },
    });
  };

  const handleExport = () => downloadFile('/admin/users/export', { q: search || undefined }, 'kiyovu-users.xlsx');

  const handlePrint = (period: PeriodParams) =>
    previewPdf('/admin/users/report', { q: search || undefined, ...period });

  return (
    <Stack>
      <Group justify="space-between">
        <Title order={2}>Users</Title>
        <Badge color="kiyovuGreen">{total} total</Badge>
      </Group>

      <Paper withBorder p="md" radius="md">
        <DataTableToolbar
          searchValue={search}
          onSearchChange={(v) => { setSearch(v); setPage(1); }}
          onAdd={() => navigate('/admin/users/new')}
          addLabel="Add User"
          onExport={handleExport}
          onPrint={handlePrint}
        />

        <DataTable<KiyovuUser>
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
          sortStatus={sortStatus}
          onSortStatusChange={setSortStatus}
          columns={[
            { accessor: 'full_name', title: 'Full Name', sortable: true },
            { accessor: 'phone', title: 'Phone' },
            { accessor: 'email', title: 'Email', render: (r) => r.email ?? '—' },
            {
              accessor: 'base_role',
              title: 'Base Role',
              render: (r) => r.base_role?.name ?? '—',
            },
            {
              accessor: 'account_status',
              title: 'Status',
              render: (r) => (
                <Badge
                  color={r.account_status?.code === 'active' ? 'green' : 'gray'}
                  variant="light"
                >
                  {r.account_status?.name ?? '—'}
                </Badge>
              ),
            },
            {
              accessor: 'actions',
              title: '',
              textAlign: 'right',
              render: (r) => (
                <Group gap={4} justify="flex-end">
                  <Tooltip label="Positions / roles">
                    <ActionIcon variant="subtle" color="kiyovuGreen" onClick={() => navigate(`/admin/users/${r.id}/positions`)}>
                      <IconUserCog size={16} />
                    </ActionIcon>
                  </Tooltip>
                  <Tooltip label="Edit">
                    <ActionIcon variant="subtle" onClick={() => navigate(`/admin/users/${r.id}/edit`)}>
                      <IconEdit size={16} />
                    </ActionIcon>
                  </Tooltip>
                  <Tooltip label="Deactivate">
                    <ActionIcon variant="subtle" color="red" onClick={() => handleDelete(r)}>
                      <IconTrash size={16} />
                    </ActionIcon>
                  </Tooltip>
                </Group>
              ),
            },
          ]}
        />
      </Paper>
    </Stack>
  );
}
