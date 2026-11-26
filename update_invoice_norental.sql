-- Update no_rental untuk invoice yang NULL atau kosong
-- Prioritas 1: Ambil dari kontrak → penawaran → penawaran_item → rental

UPDATE invoices inv
INNER JOIN inv_kontraks k ON inv.kontrak_id = k.id
INNER JOIN inv_penawaran_items pi ON pi.penawaran_id = k.penawaran_id
INNER JOIN rentals r ON r.id = pi.rental_id
SET inv.no_rental = r.no_rental
WHERE (inv.no_rental IS NULL OR inv.no_rental = '')
AND k.penawaran_id IS NOT NULL
AND r.no_rental IS NOT NULL;

-- Prioritas 2: Ambil dari penawaran_id langsung (FK lama)
UPDATE invoices inv
INNER JOIN inv_penawaran_items pi ON pi.penawaran_id = inv.penawaran_id
INNER JOIN rentals r ON r.id = pi.rental_id
SET inv.no_rental = r.no_rental
WHERE (inv.no_rental IS NULL OR inv.no_rental = '')
AND inv.penawaran_id IS NOT NULL
AND r.no_rental IS NOT NULL;

-- Prioritas 3: Ambil dari pivot invoice_penawarans (many-to-many)
UPDATE invoices inv
INNER JOIN invoice_penawarans ip ON ip.invoice_id = inv.id
INNER JOIN inv_penawaran_items pi ON pi.penawaran_id = ip.penawaran_id
INNER JOIN rentals r ON r.id = pi.rental_id
SET inv.no_rental = r.no_rental
WHERE (inv.no_rental IS NULL OR inv.no_rental = '')
AND r.no_rental IS NOT NULL
LIMIT 1;

-- Cek hasil
SELECT 
    id,
    invoice_no,
    no_rental,
    kontrak_id,
    penawaran_id,
    customer_name
FROM invoices
WHERE no_rental IS NOT NULL
ORDER BY id DESC
LIMIT 10;
