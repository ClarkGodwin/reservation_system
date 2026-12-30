/**
 * Any modification here has to match the Review.php model
 */

export type Review = {
    id: number;
    author_id: number;
    service_id: number;
    note: string;
    created_at: string;
    updated_at: string;
};
