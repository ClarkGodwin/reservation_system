/**
 * Any modification here has to match the Rating.php model
 */

export type Review = {
    id: number;
    author_id: number;
    service_id: number;
    note: number;
    created_at: string;
    updated_at: string;
};
