/*
 * Any modification here has to match the Booking.php model
 */
export type Booking = {
    id : number;
    customer_id : number;
    service_id : number;
    day : number;
    start_time : string;
    end_time : string;
    status : string;
    expired_at : string;
    reminder_email_sent_at : string;
    confirmation_email_sent_at : string;
    cancelled_at : string;
    cancelled_by : number;
    cancellation_reason : string;
    created_at : string;
    updated_at : string;
}
