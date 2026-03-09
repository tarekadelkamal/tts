
DELIMITER $$

CREATE TRIGGER prevent_delete_group
BEFORE DELETE
ON aims_groups
FOR EACH ROW
BEGIN
 
    CALL cannot_delete_error; -- raise an error to prevent deleting from the table
  
END
$$