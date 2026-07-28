import { useEffect, useState } from 'react';
import { useParams } from 'react-router-dom';
import {
  Paper, Title, Table, Badge, Button, Group, Select, TextInput, Stack, ActionIcon, Tooltip, Text,
} from '@mantine/core';
import { DatePickerInput } from '@mantine/dates';
import { useForm } from '@mantine/form';
import { notifications } from '@mantine/notifications';
import { IconTrash, IconRefresh, IconPlus } from '@tabler/icons-react';
import { apiClient } from '../../../lib/apiClient';
import { usersApi, type UserPositionRecord } from './usersApi';

interface PositionOption { value: string; label: string; term: number | null }

/**
 * §2.2 of the architecture plan: this is the actual "activate any specific
 * role or task dynamically" screen. Instead of the Super Admin choosing
 * from 34 fixed roles, they pick a user's base role once (UserFormPage)
 * and then add/remove specific organizational positions here — each
 * addition immediately grants that position's permission bundle, each
 * removal immediately revokes it.
 */
export default function UserPositionsPage() {
  const { id } = useParams();
  const userId = Number(id);
  const [positions, setPositions] = useState<UserPositionRecord[]>([]);
  const [availablePositions, setAvailablePositions] = useState<PositionOption[]>([]);
  const [loading, setLoading] = useState(false);

  const form = useForm({
    initialValues: { organizational_position_id: '', start_date: new Date(), end_date: null as Date | null },
  });

  const loadPositions = async () => {
    setLoading(true);
    const { data } = await usersApi.positions(userId);
    setPositions(data.map((p: {
      id: number; organizational_position_id: number;
      position: { title_en: string; unit: { name_en: string } };
      start_date: string; end_date: string | null; status: { code: string; name_en: string };
    }) => ({
      id: p.id,
      position_id: p.organizational_position_id,
      title: p.position?.title_en,
      unit: p.position?.unit?.name_en,
      start_date: p.start_date,
      end_date: p.end_date,
      status: p.status?.code,
      status_label: p.status?.name_en,
    })));
    setLoading(false);
  };

  useEffect(() => {
    loadPositions();
    // Not exposed via the generic lookup registry (it needs the unit
    // relationship for display) — a dedicated read endpoint ships with
    // Bundle 2 alongside the Governance modules; for now this reads the
    // same organizational_positions table directly.
    apiClient.get('/admin/lookups/organizational-positions').then(({ data }) => {
      setAvailablePositions(
        data.map((p: { id: number; title_en: string; default_term_years: number | null }) => ({
          value: String(p.id),
          label: p.title_en,
          term: p.default_term_years,
        }))
      );
    }).catch(() => undefined);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [userId]);

  const handleAssign = form.onSubmit(async (values) => {
    try {
      await usersApi.assignPosition(userId, {
        organizational_position_id: Number(values.organizational_position_id),
        start_date: values.start_date.toISOString().slice(0, 10),
        end_date: values.end_date ? values.end_date.toISOString().slice(0, 10) : undefined,
      });
      notifications.show({ color: 'green', message: 'Position activated.' });
      form.reset();
      loadPositions();
    } catch {
      notifications.show({ color: 'red', title: 'Error', message: 'Could not assign position.' });
    }
  });

  const handleRevoke = async (userPositionId: number) => {
    await usersApi.revokePosition(userId, userPositionId);
    notifications.show({ color: 'green', message: 'Position revoked.' });
    loadPositions();
  };

  const handleRenew = async (userPositionId: number) => {
    await usersApi.renewPosition(userId, userPositionId);
    notifications.show({ color: 'green', message: 'Position renewed.' });
    loadPositions();
  };

  return (
    <Stack>
      <Title order={2}>Positions & Dynamic Permissions</Title>
      <Text c="dimmed" size="sm">
        Activate or deactivate specific organizational positions for this user. Each active
        position grants its permission bundle immediately; revoking removes it immediately.
      </Text>

      <Paper withBorder p="md" radius="md">
        <form onSubmit={handleAssign}>
          <Group align="flex-end">
            <Select
              label="Position"
              placeholder="Select a position to activate"
              data={availablePositions}
              searchable
              w={320}
              required
              {...form.getInputProps('organizational_position_id')}
            />
            <DatePickerInput label="Start date" w={160} {...form.getInputProps('start_date')} />
            <DatePickerInput
              label="End date (auto if term-limited)"
              w={200}
              clearable
              {...form.getInputProps('end_date')}
            />
            <Button type="submit" leftSection={<IconPlus size={16} />} color="kiyovuGreen">
              Activate
            </Button>
          </Group>
        </form>
      </Paper>

      <Paper withBorder p="md" radius="md">
        <Table striped highlightOnHover>
          <Table.Thead>
            <Table.Tr>
              <Table.Th>Position</Table.Th>
              <Table.Th>Unit</Table.Th>
              <Table.Th>Start</Table.Th>
              <Table.Th>End</Table.Th>
              <Table.Th>Status</Table.Th>
              <Table.Th />
            </Table.Tr>
          </Table.Thead>
          <Table.Tbody>
            {positions.map((p) => (
              <Table.Tr key={p.id}>
                <Table.Td>{p.title}</Table.Td>
                <Table.Td>{p.unit}</Table.Td>
                <Table.Td>{p.start_date}</Table.Td>
                <Table.Td>{p.end_date ?? '—'}</Table.Td>
                <Table.Td>
                  <Badge color="green" variant="light">Active</Badge>
                </Table.Td>
                <Table.Td>
                  <Group gap={4} justify="flex-end">
                    <Tooltip label="Renew term">
                      <ActionIcon variant="subtle" onClick={() => handleRenew(p.id)}>
                        <IconRefresh size={16} />
                      </ActionIcon>
                    </Tooltip>
                    <Tooltip label="Revoke">
                      <ActionIcon variant="subtle" color="red" onClick={() => handleRevoke(p.id)}>
                        <IconTrash size={16} />
                      </ActionIcon>
                    </Tooltip>
                  </Group>
                </Table.Td>
              </Table.Tr>
            ))}
            {!loading && positions.length === 0 && (
              <Table.Tr><Table.Td colSpan={6}><Text c="dimmed" ta="center">No positions assigned yet.</Text></Table.Td></Table.Tr>
            )}
          </Table.Tbody>
        </Table>
      </Paper>
    </Stack>
  );
}
