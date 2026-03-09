SET @status_text = "OPEN", # enter desired status text here as per example 
@from_date = "2024-07-01",# enter desired from date here as per example 
@to_date = "2024-08-24";# enter desired to date here as per example    
SELECT
	count(DISTINCT item_id)
FROM
	aims_core_log
WHERE
	status_text = @status_text
AND (DATE(FROM_UNIXTIME(create_date)) BETWEEN @from_date AND @to_date);