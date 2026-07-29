import { useEffect, useState } from 'react';
import { useParams } from 'react-router-dom';
import {
  Title, Text, Paper, Stack, Group, Badge, Button, Table, Select, Modal, Textarea, NumberInput, Switch,
} from '@mantine/core';
import { useDisclosure } from '@mantine/hooks';
import { useForm } from '@mantine/form';
import { notifications } from '@mantine/notifications';
import { IconPlus } from '@tabler/icons-react';
import { RichTextField } from '../../../components/forms/RichTextField';
import { useLookupOptions } from '../../../lib/useLookupOptions';
import { meetingsApi } from './meetingsApi';

interface MeetingDetail {
  id: number;
  title: string;
  unit: { name_en: string };
  type: { name_en: string };
  status: { name_en: string };
  scheduled_at: string;
  agenda: string | null;
  minutes: string | null;
  quorum_met: boolean | null;
  attendees: { id: number; user: { id: number; full_name: string }; status: { name_en: string } }[];
  resolutions: { id: number; resolution_text: string; votes_for: number; votes_against: number; votes_abstain: number; outcome: { name_en: string } }[];
}

export default function MeetingDetailPage() {
  const { id } = useParams();
  const meetingId = Number(id);
  const [meeting, setMeeting] = useState<MeetingDetail | null>(null);
  const [minutes, setMinutes] = useState('');
  const [savingMinutes, setSavingMinutes] = useState(false);
  const [quorumOpened, { open: openQuorum, close: closeQuorum }] = useDisclosure(false);
  const [resolutionOpened, { open: openResolution, close: closeResolution }] = useDisclosure(false);
  const { options: outcomeOptions } = useLookupOptions('resolution-outcome-statuses');

  const resolutionForm = useForm({
    initialValues: { resolution_text: '', votes_for: 0, votes_against: 0, votes_abstain: 0, outcome_status_id: '' },
  });

  const load = async () => {
    const { data } = await meetingsApi.get(meetingId);
    setMeeting(data);
    setMinutes(data.minutes ?? '');
  };

  useEffect(() => { load(); }, [meetingId]);

  const saveMinutes = async () => {
    setSavingMinutes(true);
    try {
      await meetingsApi.update(meetingId, { minutes, status_id: undefined });
      notifications.show({ color: 'green', message: 'Minutes saved.' });
    } finally {
      setSavingMinutes(false);
    }
  };

  const setQuorum = async (met: boolean) => {
    await meetingsApi.update(meetingId, { quorum_met: met });
    notifications.show({ color: 'green', message: 'Quorum recorded.' });
    closeQuorum();
    load();
  };

  const submitResolution = resolutionForm.onSubmit(async (values) => {
    await meetingsApi.addResolution(meetingId, {
      ...values,
      outcome_status_id: Number(values.outcome_status_id),
    });
    notifications.show({ color: 'green', message: 'Resolution recorded.' });
    closeResolution();
    resolutionForm.reset();
    load();
  });

  if (!meeting) return null;

  return (
    <Stack>
      <div>
        <Title order={2}>{meeting.title}</Title>
        <Text c="dimmed" size="sm">{meeting.unit.name_en} — {meeting.type.name_en}</Text>
      </div>

      <Group>
        <Badge color="kiyovuGreen">{meeting.status.name_en}</Badge>
        <Badge variant="light">{new Date(meeting.scheduled_at).toLocaleString()}</Badge>
        {meeting.quorum_met !== null && (
          <Badge color={meeting.quorum_met ? 'green' : 'red'} variant="light">
            Quorum {meeting.quorum_met ? 'met' : 'not met'}
          </Badge>
        )}
        {meeting.quorum_met === null && (
          <Button size="xs" variant="light" onClick={openQuorum}>Record quorum</Button>
        )}
      </Group>

      {meeting.agenda && (
        <Paper withBorder p="md" radius="md">
          <Text fw={600} mb="xs">Agenda</Text>
          <div dangerouslySetInnerHTML={{ __html: meeting.agenda }} />
        </Paper>
      )}

      <Paper withBorder p="md" radius="md">
        <Text fw={600} mb="xs">Minutes</Text>
        <RichTextField value={minutes} onChange={setMinutes} minHeight={200} />
        <Group justify="flex-end" mt="sm">
          <Button color="kiyovuGreen" loading={savingMinutes} onClick={saveMinutes}>Save Minutes</Button>
        </Group>
      </Paper>

      <Paper withBorder p="md" radius="md">
        <Group justify="space-between" mb="sm">
          <Text fw={600}>Attendance</Text>
        </Group>
        <Table striped>
          <Table.Thead>
            <Table.Tr><Table.Th>Member</Table.Th><Table.Th>Status</Table.Th></Table.Tr>
          </Table.Thead>
          <Table.Tbody>
            {meeting.attendees.map((a) => (
              <Table.Tr key={a.id}>
                <Table.Td>{a.user.full_name}</Table.Td>
                <Table.Td><Badge variant="light">{a.status.name_en}</Badge></Table.Td>
              </Table.Tr>
            ))}
            {meeting.attendees.length === 0 && (
              <Table.Tr><Table.Td colSpan={2}><Text c="dimmed" ta="center">No attendance recorded yet.</Text></Table.Td></Table.Tr>
            )}
          </Table.Tbody>
        </Table>
      </Paper>

      <Paper withBorder p="md" radius="md">
        <Group justify="space-between" mb="sm">
          <Text fw={600}>Resolutions</Text>
          <Button size="xs" leftSection={<IconPlus size={14} />} color="kiyovuGreen" onClick={openResolution}>
            Add Resolution
          </Button>
        </Group>
        <Table striped>
          <Table.Thead>
            <Table.Tr>
              <Table.Th>Resolution</Table.Th><Table.Th>For</Table.Th><Table.Th>Against</Table.Th>
              <Table.Th>Abstain</Table.Th><Table.Th>Outcome</Table.Th>
            </Table.Tr>
          </Table.Thead>
          <Table.Tbody>
            {meeting.resolutions.map((r) => (
              <Table.Tr key={r.id}>
                <Table.Td>{r.resolution_text}</Table.Td>
                <Table.Td>{r.votes_for}</Table.Td>
                <Table.Td>{r.votes_against}</Table.Td>
                <Table.Td>{r.votes_abstain}</Table.Td>
                <Table.Td><Badge variant="light">{r.outcome.name_en}</Badge></Table.Td>
              </Table.Tr>
            ))}
            {meeting.resolutions.length === 0 && (
              <Table.Tr><Table.Td colSpan={5}><Text c="dimmed" ta="center">No resolutions yet.</Text></Table.Td></Table.Tr>
            )}
          </Table.Tbody>
        </Table>
      </Paper>

      <Modal opened={quorumOpened} onClose={closeQuorum} title="Record quorum">
        <Stack>
          <Text size="sm">Was quorum met for this meeting?</Text>
          <Group justify="center">
            <Switch label="Quorum met" onChange={(e) => setQuorum(e.currentTarget.checked)} />
          </Group>
        </Stack>
      </Modal>

      <Modal opened={resolutionOpened} onClose={closeResolution} title="Add Resolution" size="lg">
        <form onSubmit={submitResolution}>
          <Stack gap="sm">
            <Textarea label="Resolution text" required minRows={3} {...resolutionForm.getInputProps('resolution_text')} />
            <Group grow>
              <NumberInput label="Votes for" min={0} {...resolutionForm.getInputProps('votes_for')} />
              <NumberInput label="Votes against" min={0} {...resolutionForm.getInputProps('votes_against')} />
              <NumberInput label="Abstain" min={0} {...resolutionForm.getInputProps('votes_abstain')} />
            </Group>
            <Select label="Outcome" data={outcomeOptions} required {...resolutionForm.getInputProps('outcome_status_id')} />
            <Group justify="flex-end">
              <Button variant="default" onClick={closeResolution}>Cancel</Button>
              <Button type="submit" color="kiyovuGreen">Save</Button>
            </Group>
          </Stack>
        </form>
      </Modal>
    </Stack>
  );
}
