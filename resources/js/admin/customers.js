import { initializeRecordTable, recordPath } from '../record-table.js';

initializeRecordTable({
    endpoint: '/common/customers',
    fields: ['id', 'name', 'email'],
    filters: { 'id-input': 'id', 'email-input': 'email' },
    action: {
        label: 'View profile',
        path: record => recordPath('/common/customer/profile', record.id),
    },
});
