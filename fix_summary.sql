-- Fix inv_summaries total_amount untuk kontrak_id = 2
-- Invoice INV-202611-0003 = 40000
-- Invoice INV-202611-0004 = 22200
-- Total harusnya = 62200, bukan 84400

UPDATE inv_summaries 
SET total_amount = (
    SELECT total 
    FROM inv_invoices 
    WHERE inv_invoices.id = inv_summaries.invoice_id
)
WHERE kontrak_id = 2;

-- Cek hasil
SELECT 
    id, 
    invoice_id, 
    total_amount, 
    payment_status 
FROM inv_summaries 
WHERE kontrak_id = 2;
