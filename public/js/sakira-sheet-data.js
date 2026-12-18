export function normalizeSheet(table) {
  if (table?.format === 'sakira-cell-mapping') {
    return {
      entry: Array.isArray(table.entry) ? table.entry : [],
      ports: Array.isArray(table.ports) ? table.ports : [],
      management: Array.isArray(table.management) ? table.management : [],
      regions: []
    };
  }
  if (table?.format === 'sakira-nv9-2026') {
    if (!Array.isArray(table.indicators) || table.indicators.length !== 7 || !Array.isArray(table.regions) || table.regions.length !== 7) throw new Error('Data NV9 belum lengkap.');
    if (!Array.isArray(table.ports) || table.ports.length !== 7 || !table.total) throw new Error('Capaian wilayah NV9 belum lengkap.');
    return {entry:table.indicators.slice(0,1), management:table.indicators.slice(1), ports:[...table.ports, table.total], regions:table.regions};
  }
  const rows = table?.rows;
  if (!Array.isArray(rows) || rows.length < 11 || !String(rows[0]?.c?.[0]?.v ?? '').toUpperCase().includes('INDIKATOR')) {
    throw new Error('Struktur tab rekap_Grafik tidak sesuai.');
  }
  const read = (row, col) => rows[row]?.c?.[col]?.v;
  const label = (row, col) => {
    const value = read(row, col);
    if (typeof value !== 'string' || !value.trim()) throw new Error('Nama indikator/lokasi belum tersedia.');
    return value.trim();
  };
  const number = (row, col) => {
    const value = read(row, col);
    if (typeof value !== 'number' || !Number.isFinite(value) || value < 0) throw new Error('Nilai grafik belum lengkap atau bukan angka.');
    return value;
  };
  const indicator = row => ({label: label(row, 0), target: number(row, 1), actual: number(row, 2), achievement: number(row, 3)});
  return {
    entry: [indicator(1)],
    ports: Array.from({length: 8}, (_, index) => ({label: label(index + 1, 8), target: number(index + 1, 9) * 100, achievement: number(index + 1, 10) * 100})),
    management: Array.from({length: 6}, (_, index) => indicator(index + 5)),
  };
}
export const formatNumber = value => new Intl.NumberFormat('id-ID', {maximumFractionDigits: 2}).format(value);
export const normalizeLabel = value => value.trim().toLowerCase().replace(/\s+/g, ' ');
export function safeSheetUrl(url) {
  if (!url) return null;
  try {
    const parsed = new URL(url);
    return parsed.protocol === 'https:' && parsed.hostname === 'docs.google.com' && /^\/spreadsheets\/d\/[A-Za-z0-9_-]+(?:\/|$)/.test(parsed.pathname) ? parsed.href : null;
  } catch { return null; }
}
