select @group_id := `group_id` from aims_groups where group_name = "FCC - Quality";

select @ads_restricted_groups := `restricted_groups` from group_statuses where group_id = 49 AND platform = "ADSL";

select @ftth_restricted_groups := `restricted_groups` from group_statuses where group_id = 49 AND platform = "FTTH";

select @vdsl_restricted_groups := `restricted_groups` from group_statuses where group_id = 49 AND platform = "VDSL";

UPDATE group_statuses set restricted_groups = @ads_restricted_groups where group_id = @group_id AND platform = "ADSL";

UPDATE group_statuses set restricted_groups = @ftth_restricted_groups where group_id = @group_id AND platform = "FTTH";

UPDATE group_statuses set restricted_groups = @vdsl_restricted_groups where group_id = @group_id AND platform = "VDSL";


