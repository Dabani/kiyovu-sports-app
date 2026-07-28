import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { Paper, Title, TextInput, PasswordInput, Select, Button, Group, Stack, Grid } from '@mantine/core';
import { useForm } from '@mantine/form';
import { notifications } from '@mantine/notifications';
import { usersApi } from './usersApi';
import { apiClient } from '../../../lib/apiClient';

interface LookupOption { value: string; label: string }

export default function UserFormPage() {
  const { id } = useParams();
  const isEdit = Boolean(id);
  const navigate = useNavigate();
  const [saving, setSaving] = useState(false);
  const [baseRoles, setBaseRoles] = useState<LookupOption[]>([]);

  const form = useForm({
    initialValues: {
      first_name: '',
      last_name: '',
      phone: '',
      email: '',
      password: '',
      password_confirmation: '',
      base_role_id: '',
    },
    validate: {
      first_name: (v) => (v.trim() ? null : 'Required'),
      last_name: (v) => (v.trim() ? null : 'Required'),
      phone: (v) => (/^\+?[0-9]{9,15}$/.test(v) ? null : 'Enter a valid phone number'),
      email: (v) => (!v || /^\S+@\S+\.\S+$/.test(v) ? null : 'Enter a valid email'),
      password: (v) => (isEdit && !v ? null : v.length >= 8 ? null : 'Minimum 8 characters'),
      base_role_id: (v) => (v ? null : 'Required'),
    },
  });

  useEffect(() => {
    apiClient.get('/admin/lookups/base-roles').then(({ data }) => {
      setBaseRoles(data.map((r: { id: number; name_en: string }) => ({ value: String(r.id), label: r.name_en })));
    });

    if (isEdit) {
      usersApi.get(Number(id)).then(({ data }) => {
        form.setValues({
          first_name: data.data.first_name,
          last_name: data.data.last_name,
          phone: data.data.phone,
          email: data.data.email ?? '',
          password: '',
          password_confirmation: '',
          base_role_id: String(data.data.base_role?.id ?? ''),
        });
      });
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [id]);

  const handleSubmit = form.onSubmit(async (values) => {
    setSaving(true);
    try {
      const payload = { ...values, base_role_id: Number(values.base_role_id) };
      if (isEdit) {
        await usersApi.update(Number(id), payload);
        notifications.show({ color: 'green', message: 'User updated.' });
      } else {
        await usersApi.create(payload);
        notifications.show({ color: 'green', message: 'User created. A welcome notification was sent.' });
      }
      navigate('/admin/users');
    } catch (err) {
      const message = (err as { response?: { data?: { message?: string } } })?.response?.data?.message
        ?? 'Could not save user.';
      notifications.show({ color: 'red', title: 'Error', message });
    } finally {
      setSaving(false);
    }
  });

  return (
    <Paper withBorder p="xl" radius="md" maw={720}>
      <Title order={2} mb="md">{isEdit ? 'Edit User' : 'Add User'}</Title>

      <form onSubmit={handleSubmit}>
        <Stack gap="md">
          <Grid>
            <Grid.Col span={6}>
              <TextInput label="First name" required {...form.getInputProps('first_name')} />
            </Grid.Col>
            <Grid.Col span={6}>
              <TextInput label="Last name" required {...form.getInputProps('last_name')} />
            </Grid.Col>
          </Grid>

          <Grid>
            <Grid.Col span={6}>
              <TextInput
                label="Phone (mandatory, unique)"
                placeholder="+2507XXXXXXXX"
                required
                {...form.getInputProps('phone')}
              />
            </Grid.Col>
            <Grid.Col span={6}>
              <TextInput label="Email (optional)" placeholder="name@example.com" {...form.getInputProps('email')} />
            </Grid.Col>
          </Grid>

          <Select
            label="Base role"
            placeholder="Select a base role"
            data={baseRoles}
            required
            searchable
            {...form.getInputProps('base_role_id')}
          />

          <Grid>
            <Grid.Col span={6}>
              <PasswordInput
                label={isEdit ? 'New password (leave blank to keep current)' : 'Password'}
                required={!isEdit}
                {...form.getInputProps('password')}
              />
            </Grid.Col>
            <Grid.Col span={6}>
              <PasswordInput label="Confirm password" {...form.getInputProps('password_confirmation')} />
            </Grid.Col>
          </Grid>

          <Group justify="flex-end">
            <Button variant="default" onClick={() => navigate('/admin/users')}>Cancel</Button>
            <Button type="submit" color="kiyovuGreen" loading={saving}>Save</Button>
          </Group>
        </Stack>
      </form>
    </Paper>
  );
}
