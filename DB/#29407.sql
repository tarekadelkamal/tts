CREATE TABLE `aims_log_sms` (
  `id` int(11) NOT NULL,
  `item_id` int(15) NOT NULL,
  `mobile_number` int(15) NOT NULL,
  `messege` text NOT NULL,
  `created_at` varchar(255) NOT NULL,
  `sent_by` int(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

go

ALTER TABLE `aims_log_sms`
  ADD PRIMARY KEY (`id`);


  go

  ALTER TABLE `aims_log_sms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;