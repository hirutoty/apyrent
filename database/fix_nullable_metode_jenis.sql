-- Ubah metode_pembayaran dan jenis_pembayaran jadi nullable
ALTER TABLE `rentals` 
MODIFY `metode_pembayaran` ENUM('tunai', 'transfer') NULL,
MODIFY `jenis_pembayaran` ENUM('lunas', 'dp') NULL;
