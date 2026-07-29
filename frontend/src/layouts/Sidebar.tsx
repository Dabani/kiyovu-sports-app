import { NavLink, Stack, Text, Divider, ScrollArea } from '@mantine/core';
import {
  IconLayoutDashboard, IconUsers, IconBuildingBank, IconGavel,
  IconShieldCheck, IconBallFootball, IconSettings, IconId, IconAward,
  IconUsersGroup, IconBriefcase, IconClipboardCheck, IconScale,
  IconFileText, IconCheckbox,
} from '@tabler/icons-react';
import { useNavigate, useLocation } from 'react-router-dom';
import { useAuth } from '../lib/AuthContext';

interface NavItem {
  label: string;
  path: string;
  icon: React.ReactNode;
  permission?: string; // module.view code; omit to always show
}

interface NavGroup {
  label: string;
  items: NavItem[];
}

// Navigation groups mirror the module domains in §3 of the architecture
// plan. Each bundle that ships a module appends its entries here; Bundle 0
// wires only the modules that exist so far (dashboard, identity & access).
const NAV_GROUPS: NavGroup[] = [
  {
    label: 'Overview',
    items: [{ label: 'Dashboard', path: '/dashboard', icon: <IconLayoutDashboard size={18} /> }],
  },
  {
    label: 'Administration',
    items: [
      { label: 'Users', path: '/admin/users', icon: <IconUsers size={18} />, permission: 'M01.view' },
      { label: 'System Settings', path: '/admin/settings', icon: <IconSettings size={18} />, permission: 'M39.view' },
    ],
  },
  {
    label: 'Governance',
    items: [
      { label: 'Members', path: '/governance/members', icon: <IconUsers size={18} />, permission: 'M02.view' },
      { label: 'Membership Applications', path: '/governance/membership-applications', icon: <IconId size={18} />, permission: 'M02.view' },
      { label: 'Honorary Membership', path: '/governance/honorary', icon: <IconAward size={18} />, permission: 'M03.view' },
      { label: 'General Assembly', path: '/governance/general-assembly', icon: <IconUsersGroup size={18} />, permission: 'M04.view' },
      { label: 'Board of Directors', path: '/governance/board', icon: <IconGavel size={18} />, permission: 'M05.view' },
      { label: 'Executive Organ', path: '/governance/executive', icon: <IconBriefcase size={18} />, permission: 'M06.view' },
      { label: 'Audit Organ', path: '/governance/audit', icon: <IconClipboardCheck size={18} />, permission: 'M07.view' },
      { label: 'Conflict Resolution', path: '/governance/conflict-resolution', icon: <IconScale size={18} />, permission: 'M08.view' },
      { label: 'Commissions', path: '/governance/commissions', icon: <IconUsersGroup size={18} />, permission: 'M09.view' },
      { label: 'Legal Commission', path: '/governance/legal', icon: <IconFileText size={18} />, permission: 'M10.view' },
      { label: 'Elections', path: '/governance/elections', icon: <IconCheckbox size={18} />, permission: 'M11.view' },
    ],
  },
  {
    label: 'Finance',
    items: [
      { label: 'Budgeting', path: '/finance/budget', icon: <IconBuildingBank size={18} />, permission: 'M16.view' },
    ],
  },
  {
    label: 'Sporting',
    items: [
      { label: 'Players', path: '/sporting/players', icon: <IconBallFootball size={18} />, permission: 'M29.view' },
    ],
  },
  {
    label: 'Compliance',
    items: [
      { label: 'Disciplinary', path: '/compliance/disciplinary', icon: <IconGavel size={18} />, permission: 'M35.view' },
      { label: 'Safeguarding', path: '/compliance/safeguarding', icon: <IconShieldCheck size={18} />, permission: 'M33.view' },
    ],
  },
];

export function Sidebar() {
  const navigate = useNavigate();
  const location = useLocation();
  const { can } = useAuth();

  return (
    <ScrollArea h="100%">
      <Stack gap="lg" p="md">
        {NAV_GROUPS.map((group) => {
          const visibleItems = group.items.filter((item) => !item.permission || can(item.permission));
          if (visibleItems.length === 0) return null;

          return (
            <div key={group.label}>
              <Text size="xs" fw={700} c="dimmed" tt="uppercase" mb={4}>
                {group.label}
              </Text>
              <Divider mb={6} />
              {visibleItems.map((item) => (
                <NavLink
                  key={item.path}
                  label={item.label}
                  leftSection={item.icon}
                  active={location.pathname === item.path}
                  onClick={() => navigate(item.path)}
                  variant="filled"
                  color="kiyovuGreen"
                  style={{ borderRadius: 8 }}
                />
              ))}
            </div>
          );
        })}
      </Stack>
    </ScrollArea>
  );
}
