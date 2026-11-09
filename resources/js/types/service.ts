export type Servie = {
    id: number;
    vendor_id: number;
    name: string;
    description: string;
    duration_minutes: number;
    price_per_duration: number;
    created_at: string;
    updated_at: string;
    [key: string]: unknown;
};
