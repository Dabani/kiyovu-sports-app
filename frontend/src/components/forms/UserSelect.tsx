import { useEffect, useState } from 'react';
import { Select } from '@mantine/core';
import { apiClient } from '../../lib/apiClient';

interface Props {
  label?: string;
  value: string;
  onChange: (value: string) => void;
  required?: boolean;
}

/** Searchable user picker (debounced) shared by every module that needs to
 *  reference a person — CRO complainant/respondent, election candidates,
 *  legal case assignee, honorary membership recipient, etc. */
export function UserSelect({ label = 'Person', value, onChange, required }: Props) {
  const [query, setQuery] = useState('');
  const [options, setOptions] = useState<{ value: string; label: string }[]>([]);

  useEffect(() => {
    if (query.length < 2) return;
    const timeout = setTimeout(() => {
      apiClient.get('/admin/users', { params: { q: query, per_page: 10 } }).then(({ data }) => {
        setOptions(data.data.map((u: { id: number; full_name: string; phone: string }) => ({
          value: String(u.id), label: `${u.full_name} (${u.phone})`,
        })));
      });
    }, 300);
    return () => clearTimeout(timeout);
  }, [query]);

  return (
    <Select
      label={label}
      placeholder="Search by name or phone"
      data={options}
      searchable
      required={required}
      value={value}
      onChange={(v) => v && onChange(v)}
      onSearchChange={setQuery}
    />
  );
}
