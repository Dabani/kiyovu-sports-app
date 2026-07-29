import { useEffect, useState, useCallback } from 'react';
import { Title, Badge, Group, Paper, Stack } from '@mantine/core';
import { DataTable } from 'mantine-datatable';
import { DataTableToolbar } from '../../../components/reporting/DataTableToolbar';
import { downloadFile, previewPdf, type PeriodParams } from '../../../lib/reporting';
import { membershipApi } from './membershipApi';

interface MemberRow {
  id: number;
  membership_number: string;
  user: { full_name: string; phone: string };
  category: { name_en: string };
  status: { name_en: string };
  joined_at: string;
  fee_exempt: boolean;
}

const PAGE_SIZE = 15;

export default function MemberRegistryPage() {
  const [records, setRecords] = useState<MemberRow[]>([]);
  const [total, setTotal] = useState(0);
  const [page, setPage] = useState(1);
  const [search, setSearch] = useState('');
  const [loading, setLoading] = useState(false);

  const fetchData = useCallback(async () => {
    setLoading(true);
    try {
      const { data } = await membershipApi.listMembers({ q: search || undefined, page, per_page: PAGE_SIZE });
      setRecords(data.data);
      setTotal(data.total ?? data.data.length);
    } finally {
      setLoading(false);
    }
  }, [search, page]);

  useEffect(() => { fetchData(); }, [fetchData]);

  return (
    <Stack>
      <Group justify="space-between">
        <Title order={2}>Effective Members Register</Title>
        <Badge color="kiyovuGreen">{total} members</Badge>
      </Group>

      <Paper withBorder p="md" radius="md">
        <DataTableToolbar
          searchValue={search}
          onSearchChange={(v) => { setSearch(v); setPage(1); }}
          canCreate={false}
          onExport={() => downloadFile('/governance/members/export', { q: search || undefined }, 'kiyovu-members.xlsx')}
          onPrint={(period: PeriodParams) => previewPdf('/governance/members/report', { q: search || undefined, ...period })}
        />

        <DataTable<MemberRow>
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
            { accessor: 'membership_number', title: 'Membership #' },
            { accessor: 'user.full_name', title: 'Name' },
            { accessor: 'user.phone', title: 'Phone' },
            { accessor: 'category.name_en', title: 'Category' },
            { accessor: 'status.name_en', title: 'Status' },
            { accessor: 'joined_at', title: 'Joined' },
            {
              accessor: 'fee_exempt',
              title: 'Fee Exempt',
              render: (r) => <Badge color={r.fee_exempt ? 'blue' : 'gray'} variant="light">{r.fee_exempt ? 'Yes' : 'No'}</Badge>,
            },
          ]}
        />
      </Paper>
    </Stack>
  );
}
