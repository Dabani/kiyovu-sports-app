import { useEffect, useState } from 'react';
import { apiClient } from './apiClient';

export interface LookupOption {
  value: string;
  label: string;
}

interface LookupRow {
  id: number;
  code?: string;
  name_en?: string;
  title_en?: string;
}

/**
 * Requirement #4: every dropdown is DB-driven. Rather than each module
 * writing its own fetch-and-map boilerplate, this hook does it once —
 * pass the lookup table key (matches backend config/lookup_tables.php)
 * and get back Mantine-ready { value, label } options.
 */
export function useLookupOptions(tableKey: string): { options: LookupOption[]; loading: boolean } {
  const [options, setOptions] = useState<LookupOption[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    let cancelled = false;
    setLoading(true);
    apiClient.get(`/admin/lookups/${tableKey}`).then(({ data }) => {
      if (cancelled) return;
      setOptions(
        (data as LookupRow[]).map((row) => ({
          value: String(row.id),
          label: row.name_en ?? row.title_en ?? row.code ?? String(row.id),
        }))
      );
      setLoading(false);
    });
    return () => { cancelled = true; };
  }, [tableKey]);

  return { options, loading };
}
