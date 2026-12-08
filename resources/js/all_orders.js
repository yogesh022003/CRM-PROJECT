import { initializeRecordTable, recordPath } from './record-table.js';

initializeRecordTable({
    endpoint: '/common/orders',
    fields: ['id', 'user_id', 'product_id', 'quantity', 'created_at'],
    filters: { 'order-id-input': 'id', 'customer-id-input': 'user_id' },
    action: {
        label: 'Details',
        path: record => recordPath('/common/order/details', record.user_id, record.product_id, record.id),
    },
});
