import { Group, Image, Text, Menu, Avatar, UnstyledButton, Burger } from '@mantine/core';
import { IconLogout, IconUser, IconChevronDown } from '@tabler/icons-react';
import { useAuth } from '../lib/AuthContext';
import { useNavigate } from 'react-router-dom';

export function Header({ opened, toggle }: { opened: boolean; toggle: () => void }) {
  const { user, logout } = useAuth();
  const navigate = useNavigate();

  return (
    <Group h="100%" px="md" justify="space-between">
      <Group>
        <Burger opened={opened} onClick={toggle} hiddenFrom="sm" size="sm" />
        <Image src="/crest-192.png" alt="Kiyovu Sports" w={32} h={32} />
        <Text fw={700} c="kiyovuGreen.8" visibleFrom="xs">Kiyovu Sports</Text>
      </Group>

      <Menu shadow="md" width={200} position="bottom-end">
        <Menu.Target>
          <UnstyledButton>
            <Group gap="xs">
              <Avatar color="kiyovuGreen" radius="xl">
                {user?.full_name?.charAt(0) ?? '?'}
              </Avatar>
              <div style={{ display: 'flex', flexDirection: 'column' }}>
                <Text size="sm" fw={500}>{user?.full_name}</Text>
                <Text size="xs" c="dimmed">{user?.base_role}</Text>
              </div>
              <IconChevronDown size={14} />
            </Group>
          </UnstyledButton>
        </Menu.Target>
        <Menu.Dropdown>
          <Menu.Item leftSection={<IconUser size={14} />} onClick={() => navigate('/profile')}>
            My profile
          </Menu.Item>
          <Menu.Divider />
          <Menu.Item
            color="red"
            leftSection={<IconLogout size={14} />}
            onClick={async () => {
              await logout();
              navigate('/login');
            }}
          >
            Sign out
          </Menu.Item>
        </Menu.Dropdown>
      </Menu>
    </Group>
  );
}
