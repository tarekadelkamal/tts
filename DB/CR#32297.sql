ALTER TABLE `aims_items` 
ADD COLUMN `msan_hostname` varchar(255) NULL AFTER `om_order_category`,
ADD COLUMN `msan_tedata_ip` varchar(255) NULL AFTER `msan_hostname`;
