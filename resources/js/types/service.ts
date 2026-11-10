/**
 * Any modification here has to match the Service.php model
 */

export type Service = {
    id: number;
    vendor_id: number;
    name: string;
    description: string;
    duration_minutes: number;
    price_per_duration: number;
    created_at: string;
    updated_at: string;
};
