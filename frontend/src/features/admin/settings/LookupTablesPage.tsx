import { useEffect, useState } from 'react';
import {
  Title, Tabs, Table, Button, Group, TextInput, ActionIcon, Modal, Stack, Switch, Text, Paper,
} from '@mantine/core';
import { useForm } from '@mantine/form';
import { useDisclosure } from '@mantine/hooks';
import { notifications } from '@mantine/notifications';
import { IconEdit, IconPlus, IconBan } from '@tabler/icons-react';
import { apiClient } from '../../../lib/apiClient';
import { LOOKUP_TABLES } from './lookupTablesRegistry';

interface LookupRow {
  id: number;
  code?: string;
  name_en: string;
  name_fr?: string | null;
  name_rw?: string | null;
  is_active?: boolean;
}

/**
 * Requirement #4: every dropdown/checkbox list in the app is a DB table,
 * never an enum. This one screen manages all of them (§M39 of the
 * architecture plan) instead of a bespoke settings page per lookup.
 */
export default function LookupTablesPage() {
  const [activeTable, setActiveTable] = useState(LOOKUP_TABLES[0].key);
  const [rows, setRows] = useState<LookupRow[]>([]);
  const [loading, setLoading] = useState(false);
  const [opened, { open, close }] = useDisclosure(false);
  const [editingId, setEditingId] = useState<number | null>(null);

  const form = useForm({
    initialValues: { code: '', name_en: '', name_fr: '', name_rw: '', is_active: true },
  });

  const loadRows = async (table: string) => {
    setLoading(true);
    try {
      const { data } = await apiClient.get(`/admin/lookups/${table}`);
      setRows(data);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => { loadRows(activeTable); }, [activeTable]);

  const openCreate = () => {
    form.reset();
    setEditingId(null);
    open();
  };

  const openEdit = (row: LookupRow) => {
    form.setValues({
      code: row.code ?? '',
      name_en: row.name_en,
      name_fr: row.name_fr ?? '',
      name_rw: row.name_rw ?? '',
      is_active: row.is_active ?? true,
    });
    setEditingId(row.id);
    open();
  };

  const handleSubmit = form.onSubmit(async (values) => {
    try {
      if (editingId) {
        await apiClient.put(`/admin/lookups/${activeTable}/${editingId}`, values);
      } else {
        await apiClient.post(`/admin/lookups/${activeTable}`, values);
      }
      notifications.show({ color: 'green', message: 'Saved.' });
      close();
      loadRows(activeTable);
    } catch {
      notifications.show({ color: 'red', title: 'Error', message: 'Could not save entry.' });
    }
  });

  const handleDeactivate = async (row: LookupRow) => {
    await apiClient.delete(`/admin/lookups/${activeTable}/${row.id}`);
    notifications.show({ color: 'green', message: 'Deactivated.' });
    loadRows(activeTable);
  };

  return (
    <Stack>
      <Title order={2}>System Settings — Lookup Tables</Title>
      <Text c="dimmed" size="sm">
        Every dropdown and checkbox list across the application is managed here — no hard-coded
        options anywhere in the code.
      </Text>

      <Paper withBorder radius="md" p="md">
        <Tabs value={activeTable} onChange={(v) => v && setActiveTable(v)}>
          <Tabs.List mb="md">
            {LOOKUP_TABLES.map((t) => (
              <Tabs.Tab key={t.key} value={t.key}>{t.label}</Tabs.Tab>
            ))}
          </Tabs.List>
        </Tabs>

        <Group justify="flex-end" mb="sm">
          <Button leftSection={<IconPlus size={16} />} color="kiyovuGreen" onClick={openCreate}>
            Add Entry
          </Button>
        </Group>

        <Table striped highlightOnHover>
          <Table.Thead>
            <Table.Tr>
              <Table.Th>Code</Table.Th>
              <Table.Th>English</Table.Th>
              <Table.Th>French</Table.Th>
              <Table.Th>Kinyarwanda</Table.Th>
              <Table.Th>Active</Table.Th>
              <Table.Th />
            </Table.Tr>
          </Table.Thead>
          <Table.Tbody>
            {!loading && rows.map((row) => (
              <Table.Tr key={row.id}>
                <Table.Td>{row.code ?? '—'}</Table.Td>
                <Table.Td>{row.name_en}</Table.Td>
                <Table.Td>{row.name_fr ?? '—'}</Table.Td>
                <Table.Td>{row.name_rw ?? '—'}</Table.Td>
                <Table.Td>{row.is_active === false ? 'No' : 'Yes'}</Table.Td>
                <Table.Td>
                  <Group gap={4} justify="flex-end">
                    <ActionIcon variant="subtle" onClick={() => openEdit(row)}>
                      <IconEdit size={16} />
                    </ActionIcon>
                    <ActionIcon variant="subtle" color="red" onClick={() => handleDeactivate(row)}>
                      <IconBan size={16} />
                    </ActionIcon>
                  </Group>
                </Table.Td>
              </Table.Tr>
            ))}
          </Table.Tbody>
        </Table>
      </Paper>

      <Modal opened={opened} onClose={close} title={editingId ? 'Edit entry' : 'Add entry'}>
        <form onSubmit={handleSubmit}>
          <Stack gap="sm">
            <TextInput label="Code" {...form.getInputProps('code')} />
            <TextInput label="Name (English)" required {...form.getInputProps('name_en')} />
            <TextInput label="Name (French)" {...form.getInputProps('name_fr')} />
            <TextInput label="Name (Kinyarwanda)" {...form.getInputProps('name_rw')} />
            <Switch label="Active" {...form.getInputProps('is_active', { type: 'checkbox' })} />
            <Group justify="flex-end">
              <Button variant="default" onClick={close}>Cancel</Button>
              <Button type="submit" color="kiyovuGreen">Save</Button>
            </Group>
          </Stack>
        </form>
      </Modal>
    </Stack>
  );
}
