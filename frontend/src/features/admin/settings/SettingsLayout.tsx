import { Tabs } from '@mantine/core';
import { Outlet, useLocation, useNavigate } from 'react-router-dom';

export default function SettingsLayout() {
  const navigate = useNavigate();
  const location = useLocation();
  const active = location.pathname.includes('translations') ? 'translations' : 'lookups';

  return (
    <div>
      <Tabs
        value={active}
        onChange={(v) => navigate(`/admin/settings/${v}`)}
        mb="md"
      >
        <Tabs.List>
          <Tabs.Tab value="lookups">Lookup Tables</Tabs.Tab>
          <Tabs.Tab value="translations">Translations</Tabs.Tab>
        </Tabs.List>
      </Tabs>
      <Outlet />
    </div>
  );
}
