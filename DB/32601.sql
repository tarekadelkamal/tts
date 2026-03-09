ALTER TABLE sms_logs
MODIFY COLUMN response TEXT,
MODIFY COLUMN request TEXT;



DELETE sms_logs

FROM sms_logs
LEFT JOIN aims_items ON sms_logs.item_id = aims_items.item_id

WHERE aims_items.item_id IS NULL;

