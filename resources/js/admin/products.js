import { initializeRecordTable, recordPath } from '../record-table.js';

initializeRecordTable({
    endpoint: '/common/products',
    fields: ['product_id', 'name', 'description', 'CP', 'SP', 'units_sold', 'units_remaining', r => '₹ '+((r.SP-r.CP)*r.units_sold)],
    filters: { 'id-input': 'product_id', 'name-input': 'name' },
    action: {
        label: 'Remove product',
        path: record => recordPath('/common/product/remove', record.product_id),
        confirm: 'Remove this product?',
    },
});
