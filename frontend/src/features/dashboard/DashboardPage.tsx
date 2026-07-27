import { Title, Text, Card, SimpleGrid, Stack } from '@mantine/core';
import { useAuth } from '../../lib/AuthContext';

export default function DashboardPage() {
  const { user } = useAuth();

  return (
    <Stack>
      <div>
        <Title order={2}>Welcome, {user?.full_name}</Title>
        <Text c="dimmed">Role: {user?.base_role}</Text>
      </div>

      <SimpleGrid cols={{ base: 1, sm: 2, lg: 4 }}>
        <Card withBorder radius="md" p="lg">
          <Text size="sm" c="dimmed">Modules available</Text>
          <Title order={3}>Bundle 0 online</Title>
        </Card>
      </SimpleGrid>

      <Text size="sm" c="dimmed">
        Role-specific dashboard widgets (governance calendar, financial KPIs, membership
        stats, disciplinary case load, etc.) ship in Bundle 8 once their source modules
        exist.
      </Text>
    </Stack>
  );
}
