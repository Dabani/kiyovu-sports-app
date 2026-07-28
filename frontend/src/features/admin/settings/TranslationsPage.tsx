import { useEffect, useState } from 'react';
import {
  Title, Table, Button, Group, TextInput, Textarea, ActionIcon, Modal, Stack, Select, Text, Paper, Pagination,
} from '@mantine/core';
import { useForm } from '@mantine/form';
import { useDisclosure } from '@mantine/hooks';
import { notifications } from '@mantine/notifications';
import { IconEdit, IconPlus, IconTrash } from '@tabler/icons-react';
import { apiClient } from '../../../lib/apiClient';

interface LanguageOption { id: number; code: string; name_en: string }

interface TranslationRow {
  id: number;
  group: string;
  key: string;
  value: string;
  language: { id: number; code: string; name_en: string };
}

/**
 * Requirement #10: the dashboard is fully translatable. Rather than
 * shipping translation files that require a redeploy to edit, every UI
 * string lives in the `translations` table and is editable here.
 */
export default function TranslationsPage() {
  const [rows, setRows] = useState<TranslationRow[]>([]);
  const [languages, setLanguages] = useState<LanguageOption[]>([]);
  const [groupFilter, setGroupFilter] = useState<string | null>(null);
  const [page, setPage] = useState(1);
  const [totalPages, setTotalPages] = useState(1);
  const [opened, { open, close }] = useDisclosure(false);
  const [editingId, setEditingId] = useState<number | null>(null);

  const form = useForm({
    initialValues: { group: '', key: '', language_id: '', value: '' },
  });

  const loadLanguages = async () => {
    const { data } = await apiClient.get('/admin/lookups/languages');
    setLanguages(data);
  };

  const loadRows = async () => {
    const { data } = await apiClient.get('/admin/translations', {
      params: { group: groupFilter || undefined, page },
    });
    setRows(data.data);
    setTotalPages(data.meta?.last_page ?? 1);
  };

  useEffect(() => { loadLanguages(); }, []);
  useEffect(() => { loadRows(); }, [groupFilter, page]);

  const openCreate = () => {
    form.reset();
    setEditingId(null);
    open();
  };

  const openEdit = (row: TranslationRow) => {
    form.setValues({ group: row.group, key: row.key, language_id: String(row.language.id), value: row.value });
    setEditingId(row.id);
    open();
  };

  const handleSubmit = form.onSubmit(async (values) => {
    try {
      if (editingId) {
        await apiClient.put(`/admin/translations/${editingId}`, { value: values.value });
      } else {
        await apiClient.post('/admin/translations', { ...values, language_id: Number(values.language_id) });
      }
      notifications.show({ color: 'green', message: 'Saved.' });
      close();
      loadRows();
    } catch {
      notifications.show({ color: 'red', title: 'Error', message: 'Could not save translation.' });
    }
  });

  const handleDelete = async (row: TranslationRow) => {
    await apiClient.delete(`/admin/translations/${row.id}`);
    notifications.show({ color: 'green', message: 'Deleted.' });
    loadRows();
  };

  return (
    <Stack>
      <Title order={2}>System Settings — Translations</Title>
      <Text c="dimmed" size="sm">
        Every label in the app is keyed as <code>group.key</code> per language. Edit values here;
        changes apply the next time the frontend refreshes its translation cache.
      </Text>

      <Paper withBorder radius="md" p="md">
        <Group justify="space-between" mb="sm">
          <TextInput
            placeholder="Filter by group (e.g. nav, membership)"
            value={groupFilter ?? ''}
            onChange={(e) => setGroupFilter(e.currentTarget.value || null)}
            w={280}
          />
          <Button leftSection={<IconPlus size={16} />} color="kiyovuGreen" onClick={openCreate}>
            Add Translation
          </Button>
        </Group>

        <Table striped highlightOnHover>
          <Table.Thead>
            <Table.Tr>
              <Table.Th>Group</Table.Th>
              <Table.Th>Key</Table.Th>
              <Table.Th>Language</Table.Th>
              <Table.Th>Value</Table.Th>
              <Table.Th />
            </Table.Tr>
          </Table.Thead>
          <Table.Tbody>
            {rows.map((row) => (
              <Table.Tr key={row.id}>
                <Table.Td>{row.group}</Table.Td>
                <Table.Td>{row.key}</Table.Td>
                <Table.Td>{row.language.name_en}</Table.Td>
                <Table.Td>{row.value.length > 60 ? `${row.value.slice(0, 60)}…` : row.value}</Table.Td>
                <Table.Td>
                  <Group gap={4} justify="flex-end">
                    <ActionIcon variant="subtle" onClick={() => openEdit(row)}>
                      <IconEdit size={16} />
                    </ActionIcon>
                    <ActionIcon variant="subtle" color="red" onClick={() => handleDelete(row)}>
                      <IconTrash size={16} />
                    </ActionIcon>
                  </Group>
                </Table.Td>
              </Table.Tr>
            ))}
          </Table.Tbody>
        </Table>

        <Group justify="center" mt="md">
          <Pagination total={totalPages} value={page} onChange={setPage} color="kiyovuGreen" />
        </Group>
      </Paper>

      <Modal opened={opened} onClose={close} title={editingId ? 'Edit translation' : 'Add translation'}>
        <form onSubmit={handleSubmit}>
          <Stack gap="sm">
            <TextInput label="Group" required disabled={Boolean(editingId)} {...form.getInputProps('group')} />
            <TextInput label="Key" required disabled={Boolean(editingId)} {...form.getInputProps('key')} />
            <Select
              label="Language"
              required
              disabled={Boolean(editingId)}
              data={languages.map((l) => ({ value: String(l.id), label: l.name_en }))}
              {...form.getInputProps('language_id')}
            />
            <Textarea label="Value" required minRows={3} {...form.getInputProps('value')} />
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
