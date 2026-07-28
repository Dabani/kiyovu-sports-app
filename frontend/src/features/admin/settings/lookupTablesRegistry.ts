// Mirrors backend/config/lookup_tables.php. Keep in sync when a new module
// bundle registers additional lookup tables (e.g. Bundle 2 will add
// membership-categories, honorary-titles, etc.).
export interface LookupTableDef {
  key: string;
  label: string;
}

export const LOOKUP_TABLES: LookupTableDef[] = [
  { key: 'base-roles', label: 'Base Roles' },
  { key: 'genders', label: 'Genders' },
  { key: 'account-statuses', label: 'Account Statuses' },
  { key: 'languages', label: 'Languages' },
  { key: 'districts', label: 'Districts' },
  { key: 'organizational-unit-types', label: 'Organizational Unit Types' },
  { key: 'position-assignment-statuses', label: 'Position Assignment Statuses' },
  { key: 'notification-channels', label: 'Notification Channels' },
  { key: 'notification-statuses', label: 'Notification Statuses' },
];
