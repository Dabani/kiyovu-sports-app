import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  Paper, TextInput, PasswordInput, Button, Title, Stack, Center, Image, Text, Alert,
} from '@mantine/core';
import { useForm } from '@mantine/form';
import { IconAlertCircle } from '@tabler/icons-react';
import { useAuth } from '../../lib/AuthContext';

export default function LoginPage() {
  const { login } = useAuth();
  const navigate = useNavigate();
  const [error, setError] = useState<string | null>(null);
  const [loading, setLoading] = useState(false);

  const form = useForm({
    initialValues: { identifier: '', password: '' },
    validate: {
      identifier: (value) => (value.trim().length === 0 ? 'Enter your phone number or email' : null),
      password: (value) => (value.length === 0 ? 'Enter your password' : null),
    },
  });

  const handleSubmit = form.onSubmit(async (values) => {
    setError(null);
    setLoading(true);
    try {
      await login(values.identifier, values.password);
      navigate('/dashboard');
    } catch {
      setError('These credentials do not match our records.');
    } finally {
      setLoading(false);
    }
  });

  return (
    <Center style={{ minHeight: '100vh', backgroundColor: '#f4f7f4' }}>
      <Paper shadow="md" radius="lg" p="xl" withBorder w={420}>
        <Stack align="center" gap="xs" mb="md">
          <Image src="/crest-192.png" alt="Kiyovu Sports" w={72} h={72} />
          <Title order={3} c="kiyovuGreen.8">Kiyovu Sports</Title>
          <Text size="sm" c="dimmed">Operations Application</Text>
        </Stack>

        <form onSubmit={handleSubmit}>
          <Stack gap="md">
            {error && (
              <Alert color="red" icon={<IconAlertCircle size={16} />}>
                {error}
              </Alert>
            )}
            <TextInput
              label="Phone number or email"
              placeholder="+2507XXXXXXXX or name@example.com"
              required
              {...form.getInputProps('identifier')}
            />
            <PasswordInput
              label="Password"
              placeholder="Your password"
              required
              {...form.getInputProps('password')}
            />
            <Button type="submit" fullWidth loading={loading} color="kiyovuGreen">
              Sign in
            </Button>
          </Stack>
        </form>
      </Paper>
    </Center>
  );
}
