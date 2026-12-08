import { initializeRecordTable } from './record-table.js';

initializeRecordTable({
    endpoint: '/common/complaints',
    fields: ['complaint_no', 'user_id', 'product_id', 'body', 'created_at'],
    filters: { 'complaint-no-input': 'complaint_no' },
});
