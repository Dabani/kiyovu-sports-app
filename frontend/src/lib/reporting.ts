import { apiClient } from './apiClient';

export type PeriodType = 'daily' | 'weekly' | 'monthly' | 'quarterly' | 'annual' | 'custom';

export interface PeriodParams {
  period: PeriodType;
  date?: string;
  week_start?: string;
  month?: string;
  quarter?: string;
  year?: string;
  from?: string;
  to?: string;
}

/**
 * Downloads a file response (Excel export or PDF report) from an
 * authenticated endpoint. Used by every module's "Export" / "Print" button
 * — see §M40 of the architecture plan (shared reporting engine).
 */
export async function downloadFile(
  url: string,
  params: Record<string, unknown>,
  filename: string
): Promise<void> {
  const response = await apiClient.get(url, { params, responseType: 'blob' });
  const blobUrl = window.URL.createObjectURL(new Blob([response.data]));
  const link = document.createElement('a');
  link.href = blobUrl;
  link.download = filename;
  document.body.appendChild(link);
  link.click();
  link.remove();
  window.URL.revokeObjectURL(blobUrl);
}

/** Opens a PDF report in a new browser tab instead of forcing a download. */
export async function previewPdf(url: string, params: Record<string, unknown>): Promise<void> {
  const response = await apiClient.get(url, { params, responseType: 'blob' });
  const blobUrl = window.URL.createObjectURL(new Blob([response.data], { type: 'application/pdf' }));
  window.open(blobUrl, '_blank');
}
