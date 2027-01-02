/**
 * Any modification here has to match the Service.php model
 */

import { User } from "./auth";

export type Service = {
    id: number;
    vendor_id: number;
    name: string;
    description: string;
    session_duration_minutes: number;
    price_per_session: number;
    is_active: boolean;
    creator?: User;
    created_at: string;
    updated_at: string;
};

export type ServicesPaginated = {
    current_page: number;
    data: Service[];
    first_page_url: string;
    from: number | null;
    last_page: number;
    last_page_url: string;
    links: {
        url: string | null;
        label: string;
        active: boolean;
    }[];
    next_page_url: string | null;
    path: string;
    per_page: number;
    prev_page_url: string | null;
    to: number | null;
    total: number;
};
