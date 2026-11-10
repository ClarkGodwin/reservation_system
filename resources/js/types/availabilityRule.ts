/**
 * Any modification here has to match the AvailabilityRule.php model
 */

export type AvailabilityRule = {
    id: number;
    vendor_id: number;
    weekdays: string;
    start_time: string;
    end_time: string;
    created_at: string;
    updated_at: string;
};
