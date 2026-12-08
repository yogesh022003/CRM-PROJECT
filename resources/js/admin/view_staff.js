import { initializeRecordTable, recordPath } from '../record-table.js';

initializeRecordTable({
    endpoint: '/admin/staff',
    fields: ['id', 'name', 'email', 'role', 'region', 'salaray', 'created_at'],
    filters: { 'name-input': 'name', 'region-input': 'region' },
    action: {
        label: 'Remove staff',
        path: record => recordPath('/admin/fire', record.id),
    },
});
