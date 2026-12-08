import { initializeRecordTable, recordPath } from './record-table.js';

initializeRecordTable({
    endpoint: '/common/stocks',
    fields: ['product_id', 'name', 'units_sold', 'units_remaining'],
    filters: { 'id-input': 'product_id' },
    action: {
        label: 'Add stock',
        path: record => recordPath('/common/stocks/add', record.product_id),
        method: 'post',
        quantity: true,
    },
});
